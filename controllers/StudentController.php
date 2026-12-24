<?php
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/../models/Progress.php";
require_once __DIR__ . "/../models/Post.php";
require_once __DIR__ . "/../models/Complaint.php";

// Everything a student does: dashboard, learn, lesson, quiz, practice, community, complaints, results.
class StudentController
{
    private mysqli $conn;
    private User $users;
    private Course $courses;
    private Progress $progress;
    private Post $posts;
    private Complaint $complaints;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->users = new User($conn);
        $this->courses = new Course($conn);
        $this->progress = new Progress($conn);
        $this->posts = new Post($conn);
        $this->complaints = new Complaint($conn);
    }

    // Only run() can be reached from the URL. Every other method is private.
    public function run(string $action): void
    {
        switch ($action) {
            case "dashboard":       $this->dashboard();       break;
            case "learn":           $this->learn();           break;
            case "lesson":          $this->lesson();          break;
            case "quiz":            $this->quiz();            break;
            case "doQuizAnswer":    $this->doQuizAnswer();    break;
            case "doQuizNext":      $this->doQuizNext();      break;
            case "quizResult":      $this->quizResult();      break;
            case "practice":        $this->practice();        break;
            case "doPracticeStart": $this->doPracticeStart(); break;
            case "practiceRun":     $this->showPractice([]);  break;
            case "doPracticeAnswer": $this->doPracticeAnswer(); break;
            case "doPracticeNext":  $this->doPracticeNext();  break;
            case "practiceEnd":     $this->practiceEnd();     break;
            case "community":       $this->showCommunity([], []); break;
            case "doPost":          $this->doPost();          break;
            case "doLike":          $this->doLike();          break;
            case "doComment":       $this->doComment();       break;
            case "doDeletePost":    $this->doDeletePost();    break;
            case "complaint":       $this->showComplaints([], []); break;
            case "doComplaint":     $this->doComplaint();     break;
            case "results":         $this->results();         break;
            default:                not_found();
        }
    }

    /* ================= dashboard ================= */

    private function dashboard(): void
    {
        $user = require_login($this->conn, ["student"]);
        $id = (int) $user["id"];

        $done = $this->progress->doneCount($id);
        $total = $this->courses->totalPublishedLevels();
        $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
        $next = $this->progress->nextLevel($id, $this->courses->published());
        $dailyMet = $user["last_active"] === date("Y-m-d");

        $me = $user;
        $title = "Student Dashboard";
        $active = "Dashboard";
        require __DIR__ . "/../views/student/dashboard.php";
    }

    /* ================= learn / lesson ================= */

    private function learn(): void
    {
        $user = require_login($this->conn, ["student"]);
        $id = (int) $user["id"];

        $done = $this->progress->doneCount($id);
        $total = $this->courses->totalPublishedLevels();
        $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
        $units = $this->progress->pathFor($id, $this->courses->published());
        $leaders = $this->users->leaderboard(5);
        $dailyMet = $user["last_active"] === date("Y-m-d");

        $me = $user;
        $title = "Learn";
        $active = "Learn";
        require __DIR__ . "/../views/student/learn.php";
    }

    // The level must exist, belong to a published course and be unlocked for this student.
    private function openLevel(array $user, int $levelId): array
    {
        $level = $this->courses->level($levelId);
        if ($level === null || !$level["is_published"] || !$this->progress->isUnlocked((int) $user["id"], $levelId)) {
            set_flash("err", "That level is not available yet.");
            redirect("student/learn");
        }
        return $level;
    }

    private function lesson(): void
    {
        $user = require_login($this->conn, ["student"]);
        $level = $this->openLevel($user, input_int("level"));
        if (!$level["has_lesson"]) {
            redirect("student/quiz", ["level" => $level["id"]]);
        }
        $number = 1;
        foreach ($this->courses->levelsOf((int) $level["course_id"]) as $i => $l) {
            if ((int) $l["id"] === (int) $level["id"]) {
                $number = $i + 1;
            }
        }
        $title = "Lesson";
        $active = "Learn";
        require __DIR__ . "/../views/student/lesson.php";
    }

    /* ================= quiz (one question at a time, state kept in the session) ================= */

    private function quiz(): void
    {
        $user = require_login($this->conn, ["student"]);

        $levelParam = input_int("level");
        if ($levelParam > 0) {                       // start a fresh quiz, then redirect so a refresh is safe
            $level = $this->openLevel($user, $levelParam);
            $tasks = [];
            foreach ($this->courses->tasksOf((int) $level["id"]) as $t) {
                $tasks[] = (int) $t["id"];
            }
            if (count($tasks) === 0) {
                set_flash("err", "This level has no questions yet.");
                redirect("student/learn");
            }
            $_SESSION["quiz"] = ["level" => (int) $level["id"], "tasks" => $tasks,
                                 "i" => 0, "right" => 0, "checked" => false, "feedback" => "", "ok" => false];
            unset($_SESSION["quiz_result"]);
            redirect("student/quiz");
        }
        $this->showQuiz([]);
    }

    private function showQuiz(array $errors): void
    {
        $user = require_login($this->conn, ["student"]);
        $quiz = $_SESSION["quiz"] ?? null;
        if ($quiz === null) {
            redirect("student/learn");
        }
        $level = $this->courses->level($quiz["level"]);
        $task = $this->courses->task($quiz["tasks"][$quiz["i"]]);
        if ($level === null || $task === null) {
            unset($_SESSION["quiz"]);
            redirect("student/learn");
        }
        $title = "Quiz";
        $active = "Learn";
        $scripts = ["forms.js", "ajax.js"];
        require __DIR__ . "/../views/student/quiz.php";
    }

    private function doQuizAnswer(): void
    {
        require_login($this->conn, ["student"]);
        require_post();
        $quiz = $_SESSION["quiz"] ?? null;
        if ($quiz === null || $quiz["checked"]) {
            if (is_ajax()) {
                json_reply(["reload" => true]);
            }
            redirect("student/quiz");
        }
        $answer = input_text("ans");
        if ($answer === "") {
            if (is_ajax()) {
                json_reply(["error" => "Type your answer first."], 422);
            }
            $this->showQuiz(["ans" => "Type your answer first."]);
            return;
        }

        $taskId = $quiz["tasks"][$quiz["i"]];
        $ok = $this->courses->isCorrect($taskId, $answer);
        $quiz["checked"] = true;
        $quiz["ok"] = $ok;
        if ($ok) {
            $quiz["right"] = $quiz["right"] + 1;
            $quiz["feedback"] = "Correct! +10 XP";
        } else {
            $answers = $this->courses->answersOf($taskId);
            $quiz["feedback"] = "Not quite. Answer: " . ($answers[0] ?? "");
        }
        $_SESSION["quiz"] = $quiz;
        if (is_ajax()) {
            json_reply(["ok" => $ok, "feedback" => $quiz["feedback"]]);
        }
        redirect("student/quiz");
    }

    private function doQuizNext(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $quiz = $_SESSION["quiz"] ?? null;
        if ($quiz === null || !$quiz["checked"]) {
            redirect("student/quiz");
        }
        $quiz["i"] = $quiz["i"] + 1;
        $quiz["checked"] = false;
        $quiz["feedback"] = "";

        if ($quiz["i"] < count($quiz["tasks"])) {
            $_SESSION["quiz"] = $quiz;
            redirect("student/quiz");
        }

        // last question done: the model applies the pass / stars / XP rules
        $level = $this->courses->level($quiz["level"]);
        $total = count($quiz["tasks"]);
        $result = $this->progress->recordQuiz((int) $user["id"], (int) $quiz["level"], $quiz["right"], $total);
        $word = $result["pass"] ? "Completed" : "Attempted";
        write_log($this->conn, $user, $word . " level " . ($level["title"] ?? "") . " (" . $quiz["right"] . "/" . $total . ")");
        $_SESSION["quiz_result"] = ["right" => $quiz["right"], "total" => $total, "level" => $level["title"] ?? "",
                                    "pass" => $result["pass"], "stars" => $result["stars"]];
        unset($_SESSION["quiz"]);
        redirect("student/quizResult");
    }

    private function quizResult(): void
    {
        $user = require_login($this->conn, ["student"]);
        $result = $_SESSION["quiz_result"] ?? null;
        if ($result === null) {
            redirect("student/learn");
        }
        $title = "Quiz result";
        $active = "Learn";
        require __DIR__ . "/../views/student/quiz_result.php";
    }

    /* ================= practice ================= */

    private function practice(): void
    {
        $user = require_login($this->conn, ["student"]);
        $pool = $this->progress->practicePool((int) $user["id"], $this->courses->published());
        $answered = (int) $user["practice_answered"];
        $correct = (int) $user["practice_correct"];
        $accuracy = $answered > 0 ? (int) round($correct / $answered * 100) : 0;
        $canStart = count($pool) > 0;

        $title = "Practice";
        $active = "Practice";
        $scripts = ["graph.js"];
        require __DIR__ . "/../views/student/practice.php";
    }

    private function doPracticeStart(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $pool = $this->progress->practicePool((int) $user["id"], $this->courses->published());
        if (count($pool) === 0) {
            set_flash("err", "Unlock a level first, then practice questions will appear here.");
            redirect("student/practice");
        }
        shuffle($pool);
        $five = [];
        foreach ($pool as $taskId) {
            if (count($five) < 5) {
                $five[] = $taskId;
            }
        }
        $_SESSION["practice"] = ["tasks" => $five, "i" => 0, "right" => 0, "checked" => false, "feedback" => ""];
        redirect("student/practiceRun");
    }

    private function showPractice(array $errors): void
    {
        $user = require_login($this->conn, ["student"]);
        $practice = $_SESSION["practice"] ?? null;
        if ($practice === null) {
            redirect("student/practice");
        }
        $task = $this->progress->taskWithLevel($practice["tasks"][$practice["i"]]);
        if ($task === null) {
            unset($_SESSION["practice"]);
            redirect("student/practice");
        }
        $title = "Quick practice";
        $active = "Practice";
        $scripts = ["forms.js", "ajax.js"];
        require __DIR__ . "/../views/student/practice_run.php";
    }

    private function doPracticeAnswer(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $practice = $_SESSION["practice"] ?? null;
        if ($practice === null || $practice["checked"]) {
            if (is_ajax()) {
                json_reply(["reload" => true]);
            }
            redirect("student/practiceRun");
        }
        $answer = input_text("pans");
        if ($answer === "") {
            if (is_ajax()) {
                json_reply(["error" => "Type your answer first."], 422);
            }
            $this->showPractice(["pans" => "Type your answer first."]);
            return;
        }

        $taskId = $practice["tasks"][$practice["i"]];
        $ok = $this->courses->isCorrect($taskId, $answer);
        $this->users->addPractice((int) $user["id"], $ok);
        if ($ok) {
            $practice["right"] = $practice["right"] + 1;
            $this->users->award((int) $user["id"], 5);
            $practice["feedback"] = "Correct! +5 XP";
        } else {
            $answers = $this->courses->answersOf($taskId);
            $practice["feedback"] = "Not quite. Answer: " . ($answers[0] ?? "");
        }
        $practice["checked"] = true;
        $_SESSION["practice"] = $practice;
        if (is_ajax()) {
            json_reply(["ok" => $ok, "feedback" => $practice["feedback"]]);
        }
        redirect("student/practiceRun");
    }

    private function doPracticeNext(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $practice = $_SESSION["practice"] ?? null;
        if ($practice === null || !$practice["checked"]) {
            redirect("student/practiceRun");
        }
        $practice["i"] = $practice["i"] + 1;
        $practice["checked"] = false;
        $practice["feedback"] = "";
        if ($practice["i"] < count($practice["tasks"])) {
            $_SESSION["practice"] = $practice;
            redirect("student/practiceRun");
        }
        write_log($this->conn, $user, "Finished quick practice (" . $practice["right"] . "/" . count($practice["tasks"]) . ")");
        $_SESSION["practice_result"] = ["right" => $practice["right"], "total" => count($practice["tasks"])];
        unset($_SESSION["practice"]);
        redirect("student/practiceEnd");
    }

    private function practiceEnd(): void
    {
        $user = require_login($this->conn, ["student"]);
        $result = $_SESSION["practice_result"] ?? null;
        if ($result === null) {
            redirect("student/practice");
        }
        $title = "Practice complete";
        $active = "Practice";
        require __DIR__ . "/../views/student/practice_end.php";
    }

    /* ================= community ================= */

    private function showCommunity(array $errors, array $old): void
    {
        $user = require_login($this->conn, ["student"]);
        $posts = $this->posts->feed((int) $user["id"]);
        $me = $user;
        $title = "Community";
        $active = "Community";
        $scripts = ["forms.js", "ajax.js"];
        require __DIR__ . "/../views/student/community.php";
    }

    private function doPost(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $text = input_text("postText");
        if (check_text($text, "Post", 5, 200) !== "") {
            $this->showCommunity(["postText" => check_text($text, "Post", 5, 200)], ["postText" => $text]);
            return;
        }
        $this->posts->create((int) $user["id"], $text);
        write_log($this->conn, $user, "Shared a post");
        redirect("student/community");
    }

    private function doLike(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $postId = input_int("post_id");
        if ($this->posts->find($postId) !== null) {
            $this->posts->toggleLike($postId, (int) $user["id"]);
            if (is_ajax()) {
                json_reply(["likes" => $this->posts->likeCount($postId)]);
            }
        }
        if (is_ajax()) {
            json_reply(["error" => "That post no longer exists."], 404);
        }
        redirect("student/community");
    }

    private function doComment(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $postId = input_int("post_id");
        $text = input_text("comment");
        if ($this->posts->find($postId) === null) {
            set_flash("err", "That post no longer exists.");
        } elseif (check_text($text, "Comment", 2, 100) !== "") {
            set_flash("err", check_text($text, "Comment", 2, 100));
        } else {
            $this->posts->addComment($postId, (int) $user["id"], $text);
        }
        redirect("student/community");
    }

    private function doDeletePost(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $post = $this->posts->find(input_int("post_id"));
        if ($post !== null && (int) $post["user_id"] === (int) $user["id"]) {    // students remove only their own posts
            $this->posts->delete((int) $post["id"]);
            write_log($this->conn, $user, "Removed post " . $post["id"]);
        }
        redirect("student/community");
    }

    /* ================= complaints ================= */

    private function showComplaints(array $errors, array $old): void
    {
        $user = require_login($this->conn, ["student"]);
        $complaints = $this->complaints->forUser((int) $user["id"]);
        $title = "Complaints";
        $active = "Complaints";
        $scripts = ["forms.js"];
        require __DIR__ . "/../views/student/complaint.php";
    }

    private function doComplaint(): void
    {
        $user = require_login($this->conn, ["student"]);
        require_post();
        $text = input_text("complaintText");
        if (check_text($text, "Complaint", 10, 200) !== "") {
            $this->showComplaints(["complaintText" => check_text($text, "Complaint", 10, 200)], ["complaintText" => $text]);
            return;
        }
        $this->complaints->create((int) $user["id"], $text);
        write_log($this->conn, $user, "Submitted a complaint");
        set_flash("ok", "Complaint submitted.");
        redirect("student/complaint");
    }

    /* ================= results ================= */

    private function results(): void
    {
        $user = require_login($this->conn, ["student"]);
        $history = $this->progress->history((int) $user["id"], 50);

        $sum = 0;
        foreach ($history as $h) {
            $sum = $sum + $h["score"] / max(1, $h["total"]);
        }
        $passed = $this->progress->doneCount((int) $user["id"]);
        $total = $this->courses->totalPublishedLevels();
        $average = count($history) > 0 ? (int) round($sum / count($history) * 100) : 0;

        $title = "Results";
        $active = "Results";
        require __DIR__ . "/../views/student/results.php";
    }
}
