<?php
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/../models/Progress.php";
require_once __DIR__ . "/../models/AssignedTask.php";

// Teacher: dashboard, course builder (courses, levels, tasks), assigned tasks, student progress.
class TeacherController
{
    private mysqli $conn;
    private Course $courses;
    private Progress $progress;
    private AssignedTask $assigned;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->courses = new Course($conn);
        $this->progress = new Progress($conn);
        $this->assigned = new AssignedTask($conn);
    }

    // Only run() can be reached from the URL. Every other method is private.
    public function run(string $action): void
    {
        switch ($action) {
            case "dashboard":         $this->dashboard();         break;
            case "courses":           $this->showCourses([], [], null); break;
            case "doAddCourse":       $this->doAddCourse();       break;
            case "doTogglePublish":   $this->doTogglePublish();   break;
            case "doRenameCourse":    $this->doRenameCourse();    break;
            case "doDeleteCourse":    $this->doDeleteCourse();    break;
            case "doAddLevel":        $this->doAddLevel();        break;
            case "doRenameLevel":     $this->doRenameLevel();     break;
            case "doDeleteLevel":     $this->doDeleteLevel();     break;
            case "doAddTask":         $this->doAddTask();         break;
            case "doEditTask":        $this->doEditTask();        break;
            case "doDeleteTask":      $this->doDeleteTask();      break;
            case "tasks":             $this->tasks();             break;
            case "doComplete":        $this->doComplete();        break;
            case "students":          $this->students();          break;
            default:                  not_found();
        }
    }

    private function dashboard(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        $students = $this->progress->studentsWithProgress();
        $totalLevels = $this->courses->totalPublishedLevels();
        $sum = 0;
        foreach ($students as $s) {
            $sum = $sum + (int) $s["done"];
        }
        $studentCount = count($students);
        $courseCount = $this->courses->countAll();
        $pending = $this->assigned->pendingCount((int) $user["id"]);
        $average = ($studentCount > 0 && $totalLevels > 0) ? (int) round($sum / $studentCount / $totalLevels * 100) : 0;

        $me = $user;
        $title = "Teacher Dashboard";
        $active = "Dashboard";
        require __DIR__ . "/../views/teacher/dashboard.php";
    }

    /* ================= courses ================= */

    private function showCourses(array $errors, array $old, ?array $editTask): void
    {
        $user = require_login($this->conn, ["teacher"]);
        if ($editTask === null && input_int("edit") > 0) {
            $editTask = $this->courses->task(input_int("edit"));
        }
        if ($editTask !== null && count($old) === 0) {
            $old = ["editQ" => $editTask["question"], "editA" => implode(", ", $editTask["answers"])];
        }
        $courses = $this->courses->allWithContent();
        $title = "Courses";
        $active = "Courses";
        $scripts = ["forms.js"];
        require __DIR__ . "/../views/teacher/courses.php";
    }

    private function doAddCourse(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $courseTitle = input_text("courseTitle");
        if (check_text($courseTitle, "Title", 3, 40) !== "") {
            $this->showCourses(["courseTitle" => check_text($courseTitle, "Title", 3, 40)], ["courseTitle" => $courseTitle], null);
            return;
        }
        $this->courses->create($courseTitle, (int) $user["id"]);
        write_log($this->conn, $user, "Created a course");
        redirect("teacher/courses");
    }

    private function doTogglePublish(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $course = $this->courses->find(input_int("course_id"));
        if ($course !== null) {
            $this->courses->togglePublish((int) $course["id"]);
            $word = $course["is_published"] ? "Unpublished " : "Published ";
            write_log($this->conn, $user, $word . $course["title"]);
        }
        redirect("teacher/courses");
    }

    private function doRenameCourse(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $newTitle = input_text("title");
        if ($this->courses->find(input_int("course_id")) === null) {
            set_flash("err", "Course not found.");
        } elseif (check_text($newTitle, "Title", 3, 40) !== "") {
            set_flash("err", check_text($newTitle, "Title", 3, 40));
        } else {
            $this->courses->rename(input_int("course_id"), $newTitle);
            write_log($this->conn, $user, "Renamed a course");
        }
        redirect("teacher/courses");
    }

    private function doDeleteCourse(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        if ($this->courses->find(input_int("course_id")) !== null) {
            $this->courses->delete(input_int("course_id"));
            write_log($this->conn, $user, "Deleted a course");
        }
        redirect("teacher/courses");
    }

    private function doAddLevel(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $name = input_text("levelName");
        if ($this->courses->find(input_int("course_id")) === null) {
            set_flash("err", "Course not found.");
        } elseif (check_text($name, "Level name", 3, 40) !== "") {
            set_flash("err", check_text($name, "Level name", 3, 40));
        } else {
            $this->courses->addLevel(input_int("course_id"), $name);
            write_log($this->conn, $user, "Added a level");
        }
        redirect("teacher/courses");
    }

    private function doRenameLevel(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $name = input_text("title");
        if (!$this->courses->levelExists(input_int("level_id"))) {
            set_flash("err", "Level not found.");
        } elseif (check_text($name, "Level name", 3, 40) !== "") {
            set_flash("err", check_text($name, "Level name", 3, 40));
        } else {
            $this->courses->renameLevel(input_int("level_id"), $name);
            write_log($this->conn, $user, "Renamed a level");
        }
        redirect("teacher/courses");
    }

    private function doDeleteLevel(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        if ($this->courses->levelExists(input_int("level_id"))) {
            $this->courses->deleteLevel(input_int("level_id"));     // its tasks and the students' completions go with it
            write_log($this->conn, $user, "Deleted a level");
        }
        redirect("teacher/courses");
    }

    private function doAddTask(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $question = input_text("taskQ");
        $answer = input_text("taskA");

        $error = "";
        if (!$this->courses->levelExists(input_int("level_id"))) {
            $error = "Please select a level.";
        } elseif (check_text($question, "Question", 5, 100) !== "") {
            $error = check_text($question, "Question", 5, 100);
        } elseif (check_text($answer, "Answer", 1, 40) !== "") {
            $error = check_text($answer, "Answer", 1, 40);
        }
        if ($error !== "") {
            set_flash("err", $error);
        } else {
            $this->courses->addTask(input_int("level_id"), $question, [$answer]);
            write_log($this->conn, $user, "Added a task");
        }
        redirect("teacher/courses");
    }

    private function doEditTask(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        $task = $this->courses->task(input_int("task_id"));
        if ($task === null) {
            set_flash("err", "Task not found.");
            redirect("teacher/courses");
        }

        $question = input_text("editQ");
        $answerText = input_text("editA");
        $answers = [];                                       // answers are typed separated by commas
        foreach (explode(",", $answerText) as $piece) {
            if (trim($piece) !== "") {
                $answers[] = trim($piece);
            }
        }

        $errors = [];
        if (check_text($question, "Question", 5, 100) !== "") $errors["editQ"] = check_text($question, "Question", 5, 100);
        if (count($answers) === 0) {
            $errors["editA"] = "Enter at least one answer.";
        } else {
            foreach ($answers as $a) {
                if (strlen($a) > 40) {
                    $errors["editA"] = "Each answer must be at most 40 characters.";
                }
            }
        }
        if (count($errors) > 0) {
            $this->showCourses($errors, ["editQ" => $question, "editA" => $answerText], $task);
            return;
        }
        $this->courses->updateTask((int) $task["id"], $question, $answers);
        write_log($this->conn, $user, "Updated a task");
        redirect("teacher/courses");
    }

    private function doDeleteTask(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        if ($this->courses->task(input_int("task_id")) !== null) {
            $this->courses->deleteTask(input_int("task_id"));
            write_log($this->conn, $user, "Deleted a task");
        }
        redirect("teacher/courses");
    }

    /* ================= tasks from the admin ================= */

    private function tasks(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        $tasks = $this->assigned->forTeacher((int) $user["id"]);
        $title = "Tasks";
        $active = "Tasks";
        require __DIR__ . "/../views/teacher/tasks.php";
    }

    private function doComplete(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        require_post();
        if ($this->assigned->complete(input_int("task_id"), (int) $user["id"])) {
            write_log($this->conn, $user, "Completed an assigned task");
        }
        redirect("teacher/tasks");
    }

    /* ================= students ================= */

    private function students(): void
    {
        $user = require_login($this->conn, ["teacher"]);
        $students = $this->progress->studentsWithProgress();
        $total = $this->courses->totalPublishedLevels();
        $title = "Students";
        $active = "Students";
        require __DIR__ . "/../views/teacher/students.php";
    }
}
