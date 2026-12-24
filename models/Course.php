<?php
// Courses, levels (with lessons) and tasks (questions with accepted answers).
class Course
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /* ---------- courses ---------- */

    public function find(int $id): ?array
    {
        return db_one($this->conn, "SELECT * FROM courses WHERE id = ?", [$id]);
    }

    public function create(string $title, int $createdBy): int
    {
        db_run($this->conn, "INSERT INTO courses (title, is_published, created_by) VALUES (?, 0, ?)", [$title, $createdBy]);
        return $this->conn->insert_id;
    }

    public function rename(int $id, string $title): void
    {
        db_run($this->conn, "UPDATE courses SET title = ? WHERE id = ?", [$title, $id]);
    }

    public function togglePublish(int $id): void
    {
        $course = $this->find($id);
        if ($course !== null) {
            $new = $course["is_published"] ? 0 : 1;
            db_run($this->conn, "UPDATE courses SET is_published = ? WHERE id = ?", [$new, $id]);
        }
    }

    public function delete(int $id): void
    {
        db_run($this->conn, "DELETE FROM courses WHERE id = ?", [$id]);
    }

    public function countAll(): int
    {
        return count(db_all($this->conn, "SELECT id FROM courses"));
    }

    // Every course with its number of levels (admin list)
    public function allWithLevelCount(): array
    {
        $courses = db_all($this->conn, "SELECT * FROM courses ORDER BY id");
        foreach ($courses as $i => $c) {
            $courses[$i]["level_count"] = count($this->levelsOf((int) $c["id"]));
        }
        return $courses;
    }

    // Published courses, each with its levels in order (student pages)
    public function published(): array
    {
        $courses = db_all($this->conn, "SELECT * FROM courses WHERE is_published = 1 ORDER BY id");
        foreach ($courses as $i => $c) {
            $levels = $this->levelsOf((int) $c["id"]);
            foreach ($levels as $j => $l) {
                $levels[$j]["has_lesson"] = $l["rule_text"] !== null && $l["rule_text"] !== "";
            }
            $courses[$i]["levels"] = $levels;
        }
        return $courses;
    }

    public function totalPublishedLevels(): int
    {
        $total = 0;
        foreach (db_all($this->conn, "SELECT id FROM courses WHERE is_published = 1") as $c) {
            $total = $total + count($this->levelsOf((int) $c["id"]));
        }
        return $total;
    }

    // level id => true, for every level of a published course
    public function publishedLevelIds(): array
    {
        $ids = [];
        foreach (db_all($this->conn, "SELECT id FROM courses WHERE is_published = 1") as $c) {
            foreach ($this->levelsOf((int) $c["id"]) as $l) {
                $ids[$l["id"]] = true;
            }
        }
        return $ids;
    }

    // Teacher builder: every course -> levels -> tasks (with accepted answers)
    public function allWithContent(): array
    {
        $courses = db_all($this->conn, "SELECT * FROM courses ORDER BY id");
        foreach ($courses as $i => $c) {
            $levels = $this->levelsOf((int) $c["id"]);
            foreach ($levels as $j => $l) {
                $levels[$j]["tasks"] = $this->tasksOf((int) $l["id"]);
            }
            $courses[$i]["levels"] = $levels;
        }
        return $courses;
    }

    /* ---------- levels ---------- */

    public function levelsOf(int $courseId): array
    {
        return db_all($this->conn, "SELECT * FROM course_levels WHERE course_id = ? ORDER BY position, id", [$courseId]);
    }

    public function level(int $id): ?array
    {
        $level = db_one($this->conn, "SELECT * FROM course_levels WHERE id = ?", [$id]);
        if ($level === null) {
            return null;
        }
        $course = $this->find((int) $level["course_id"]);
        $level["course_title"] = $course["title"] ?? "";
        $level["is_published"] = $course["is_published"] ?? 0;
        $level["examples"] = db_all(
            $this->conn,
            "SELECT expression, explanation FROM level_examples WHERE level_id = ? ORDER BY position, id",
            [$id]
        );
        $level["has_lesson"] = $level["rule_text"] !== null && $level["rule_text"] !== "";
        return $level;
    }

    public function levelExists(int $id): bool
    {
        return db_one($this->conn, "SELECT id FROM course_levels WHERE id = ?", [$id]) !== null;
    }

    public function addLevel(int $courseId, string $title): int
    {
        $next = 1;
        foreach ($this->levelsOf($courseId) as $l) {
            $next = (int) $l["position"] + 1;      // levels come ordered by position, so the last one wins
        }
        db_run($this->conn, "INSERT INTO course_levels (course_id, title, position) VALUES (?, ?, ?)", [$courseId, $title, $next]);
        return $this->conn->insert_id;
    }

    public function renameLevel(int $id, string $title): void
    {
        db_run($this->conn, "UPDATE course_levels SET title = ? WHERE id = ?", [$title, $id]);
    }

    public function deleteLevel(int $id): void
    {
        db_run($this->conn, "DELETE FROM course_levels WHERE id = ?", [$id]);
    }

    /* ---------- tasks ---------- */

    public function tasksOf(int $levelId): array
    {
        $tasks = db_all($this->conn, "SELECT id, level_id, question FROM course_tasks WHERE level_id = ? ORDER BY id", [$levelId]);
        foreach ($tasks as $i => $t) {
            $tasks[$i]["answers"] = $this->answersOf((int) $t["id"]);
        }
        return $tasks;
    }

    public function task(int $id): ?array
    {
        $task = db_one($this->conn, "SELECT id, level_id, question FROM course_tasks WHERE id = ?", [$id]);
        if ($task === null) {
            return null;
        }
        $level = db_one($this->conn, "SELECT title FROM course_levels WHERE id = ?", [$task["level_id"]]);
        $task["level_title"] = $level["title"] ?? "";
        $task["answers"] = $this->answersOf($id);
        return $task;
    }

    public function answersOf(int $taskId): array
    {
        $answers = [];
        foreach (db_all($this->conn, "SELECT answer FROM course_task_answers WHERE task_id = ? ORDER BY id", [$taskId]) as $row) {
            $answers[] = $row["answer"];
        }
        return $answers;
    }

    public function addTask(int $levelId, string $question, array $answers): int
    {
        db_run($this->conn, "INSERT INTO course_tasks (level_id, question, answer) VALUES (?, ?, ?)", [$levelId, $question, $answers[0]]);
        $id = $this->conn->insert_id;
        $this->saveAnswers($id, $answers);
        return $id;
    }

    public function updateTask(int $id, string $question, array $answers): void
    {
        db_run($this->conn, "UPDATE course_tasks SET question = ?, answer = ? WHERE id = ?", [$question, $answers[0], $id]);
        $this->saveAnswers($id, $answers);
    }

    public function deleteTask(int $id): void
    {
        db_run($this->conn, "DELETE FROM course_tasks WHERE id = ?", [$id]);
    }

    private function saveAnswers(int $taskId, array $answers): void
    {
        db_run($this->conn, "DELETE FROM course_task_answers WHERE task_id = ?", [$taskId]);
        foreach ($answers as $a) {
            db_run($this->conn, "INSERT INTO course_task_answers (task_id, answer) VALUES (?, ?)", [$taskId, $a]);
        }
    }

    // Business rule: spaces, * and upper / lower case do not matter
    private function normalize(string $text): string
    {
        $text = strtolower($text);
        $text = str_replace(" ", "", $text);
        $text = str_replace("*", "", $text);
        $text = str_replace("\t", "", $text);
        return $text;
    }

    public function isCorrect(int $taskId, string $input): bool
    {
        $given = $this->normalize($input);
        foreach ($this->answersOf($taskId) as $a) {
            if ($this->normalize($a) === $given) {
                return true;
            }
        }
        return false;
    }
}
