<?php
// A student's progress: finished levels, quiz attempts, unlock rule and practice pool.
class Progress
{
    private mysqli $conn;
    private Course $courses;
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->courses = new Course($conn);
        $this->users = new User($conn);
    }

    // level id => completion row, for one student
    public function completions(int $userId): array
    {
        $map = [];
        foreach (db_all($this->conn, "SELECT * FROM level_completions WHERE user_id = ?", [$userId]) as $row) {
            $map[$row["level_id"]] = $row;
        }
        return $map;
    }

    // Levels of published courses that the student finished
    public function doneCount(int $userId): int
    {
        $published = $this->courses->publishedLevelIds();
        $count = 0;
        foreach ($this->completions($userId) as $levelId => $row) {
            if (isset($published[$levelId])) {
                $count = $count + 1;
            }
        }
        return $count;
    }

    // Adds "done", "stars", "open" to every level and "current" to every course.
    // Rule: the first level is open; every other level opens after the one before it is finished.
    public function pathFor(int $userId, array $courses): array
    {
        $done = $this->completions($userId);
        foreach ($courses as $i => $course) {
            $levels = $course["levels"];
            $current = -1;
            foreach ($levels as $j => $level) {
                $levels[$j]["done"] = isset($done[$level["id"]]);
                $levels[$j]["stars"] = isset($done[$level["id"]]) ? (int) $done[$level["id"]]["stars"] : 0;
                $levels[$j]["open"] = $j === 0 || $levels[$j - 1]["done"];
                if ($current < 0 && !$levels[$j]["done"] && $levels[$j]["open"]) {
                    $current = $j;
                }
            }
            $courses[$i]["levels"] = $levels;
            $courses[$i]["current"] = $current;
        }
        return $courses;
    }

    public function isUnlocked(int $userId, int $levelId): bool
    {
        $level = db_one($this->conn, "SELECT course_id FROM course_levels WHERE id = ?", [$levelId]);
        if ($level === null) {
            return false;
        }
        $previous = 0;                      // id of the level before this one
        $first = true;
        foreach ($this->courses->levelsOf((int) $level["course_id"]) as $l) {
            if ((int) $l["id"] === $levelId) {
                if ($first) {
                    return true;
                }
                return db_one($this->conn, "SELECT user_id FROM level_completions WHERE user_id = ? AND level_id = ?", [$userId, $previous]) !== null;
            }
            $previous = (int) $l["id"];
            $first = false;
        }
        return false;
    }

    // The first open level that is not finished yet (dashboard "Continue" box)
    public function nextLevel(int $userId, array $courses): ?array
    {
        foreach ($this->pathFor($userId, $courses) as $c) {
            if ($c["current"] >= 0) {
                $level = $c["levels"][$c["current"]];
                $level["course_title"] = $c["title"];
                return $level;
            }
        }
        return null;
    }

    // Business rules for a finished quiz: pass at 60%, stars by score, 10 XP per right answer.
    public function recordQuiz(int $userId, int $levelId, int $right, int $total): array
    {
        $pass = $total > 0 && $right / $total >= 0.6;
        if ($right === $total) {
            $stars = 3;
        } elseif ($right / $total >= 0.8) {
            $stars = 2;
        } else {
            $stars = 1;
        }
        $passed = $pass ? 1 : 0;

        db_run(
            $this->conn,
            "INSERT INTO quiz_attempts (user_id, level_id, score, total, passed, stars) VALUES (?, ?, ?, ?, ?, ?)",
            [$userId, $levelId, $right, $total, $passed, $stars]
        );
        if ($pass) {
            $existing = db_one($this->conn, "SELECT user_id FROM level_completions WHERE user_id = ? AND level_id = ?", [$userId, $levelId]);
            if ($existing === null) {
                db_run(
                    $this->conn,
                    "INSERT INTO level_completions (user_id, level_id, score, total, stars) VALUES (?, ?, ?, ?, ?)",
                    [$userId, $levelId, $right, $total, $stars]
                );
            } else {
                db_run(
                    $this->conn,
                    "UPDATE level_completions SET score = ?, total = ?, stars = ? WHERE user_id = ? AND level_id = ?",
                    [$right, $total, $stars, $userId, $levelId]
                );
            }
        }
        $this->users->award($userId, $right * 10);
        return ["pass" => $pass, "stars" => $stars];
    }

    // The latest quiz attempts, newest first
    public function history(int $userId, int $limit): array
    {
        $attempts = db_all($this->conn, "SELECT * FROM quiz_attempts WHERE user_id = ? ORDER BY id DESC", [$userId]);
        $list = [];
        foreach ($attempts as $a) {
            if (count($list) >= $limit) {
                break;
            }
            $level = db_one($this->conn, "SELECT title, course_id FROM course_levels WHERE id = ?", [$a["level_id"]]);
            $course = $level === null ? null : $this->courses->find((int) $level["course_id"]);
            $a["level_title"] = $level["title"] ?? "";
            $a["course_title"] = $course["title"] ?? "";
            $list[] = $a;
        }
        return $list;
    }

    // Task ids the student may practise: tasks of open levels in published courses
    public function practicePool(int $userId, array $courses): array
    {
        $pool = [];
        foreach ($this->pathFor($userId, $courses) as $c) {
            foreach ($c["levels"] as $l) {
                if ($l["open"]) {
                    foreach (db_all($this->conn, "SELECT id FROM course_tasks WHERE level_id = ?", [$l["id"]]) as $t) {
                        $pool[] = (int) $t["id"];
                    }
                }
            }
        }
        return $pool;
    }

    public function taskWithLevel(int $taskId): ?array
    {
        return $this->courses->task($taskId);
    }

    // Students with the number of levels they finished (teacher and officer tables)
    public function studentsWithProgress(): array
    {
        $students = db_all($this->conn, "SELECT id, name, email, xp, streak FROM users WHERE role = 'student' ORDER BY id");
        $published = $this->courses->publishedLevelIds();
        $counts = [];
        foreach (db_all($this->conn, "SELECT user_id, level_id FROM level_completions") as $d) {
            if (isset($published[$d["level_id"]])) {
                $counts[$d["user_id"]] = ($counts[$d["user_id"]] ?? 0) + 1;
            }
        }
        foreach ($students as $i => $s) {
            $students[$i]["done"] = $counts[$s["id"]] ?? 0;
        }
        return $students;
    }
}
