<?php
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/../models/Progress.php";
require_once __DIR__ . "/../models/Post.php";
require_once __DIR__ . "/../models/Complaint.php";
require_once __DIR__ . "/../models/SmsLog.php";

// Complaint officer: dashboard, complaints, content review, student profiles, SMS to parents.
class OfficerController
{
    private mysqli $conn;
    private User $users;
    private Course $courses;
    private Progress $progress;
    private Post $posts;
    private Complaint $complaints;
    private SmsLog $sms;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->users = new User($conn);
        $this->courses = new Course($conn);
        $this->progress = new Progress($conn);
        $this->posts = new Post($conn);
        $this->complaints = new Complaint($conn);
        $this->sms = new SmsLog($conn);
    }

    // Only run() can be reached from the URL. Every other method is private.
    public function run(string $action): void
    {
        switch ($action) {
            case "dashboard":    $this->dashboard();    break;
            case "complaints":   $this->complaintList(); break;
            case "doStatus":     $this->doStatus();     break;
            case "review":       $this->review();       break;
            case "doLike":       $this->doLike();       break;
            case "doRemovePost": $this->doRemovePost(); break;
            case "students":     $this->students();     break;
            case "sms":          $this->smsPage();      break;
            case "doSms":        $this->doSms();        break;
            default:             not_found();
        }
    }

    private function dashboard(): void
    {
        $user = require_login($this->conn, ["officer"]);
        $counts = $this->complaints->counts();
        $me = $user;
        $title = "Officer Dashboard";
        $active = "Dashboard";
        require __DIR__ . "/../views/officer/dashboard.php";
    }

    /* ================= complaints ================= */

    private function complaintList(): void
    {
        $user = require_login($this->conn, ["officer"]);
        $complaints = $this->complaints->allWithStudent();
        $statuses = $this->complaints->statuses();
        $title = "Complaints";
        $active = "Complaints";
        require __DIR__ . "/../views/officer/complaints.php";
    }

    private function doStatus(): void
    {
        $user = require_login($this->conn, ["officer"]);
        require_post();
        $complaint = $this->complaints->find(input_int("complaint_id"));
        $status = input_text("status");
        if ($complaint === null || !in_array($status, $this->complaints->statuses(), true)) {
            set_flash("err", "Could not change the status.");
        } else {
            $this->complaints->setStatus((int) $complaint["id"], $status);
            write_log($this->conn, $user, "Set complaint C-" . $complaint["id"] . " to " . $status);
        }
        redirect("officer/complaints");
    }

    /* ================= content review ================= */

    private function review(): void
    {
        $user = require_login($this->conn, ["officer"]);
        $posts = $this->posts->feed((int) $user["id"]);
        $title = "Content Review";
        $active = "Content Review";
        require __DIR__ . "/../views/officer/review.php";
    }

    private function doLike(): void
    {
        $user = require_login($this->conn, ["officer"]);
        require_post();
        if ($this->posts->find(input_int("post_id")) !== null) {
            $this->posts->toggleLike(input_int("post_id"), (int) $user["id"]);
        }
        redirect("officer/review");
    }

    private function doRemovePost(): void
    {
        $user = require_login($this->conn, ["officer"]);
        require_post();
        $post = $this->posts->find(input_int("post_id"));
        if ($post !== null) {
            $this->posts->delete((int) $post["id"]);
            write_log($this->conn, $user, "Removed post " . $post["id"]);
        }
        redirect("officer/review");
    }

    /* ================= students ================= */

    private function students(): void
    {
        $user = require_login($this->conn, ["officer"]);
        $students = $this->progress->studentsWithProgress();
        $total = $this->courses->totalPublishedLevels();
        $title = "Students";
        $active = "Students";
        require __DIR__ . "/../views/officer/students.php";
    }

    /* ================= SMS ================= */

    private function smsPage(): void
    {
        $user = require_login($this->conn, ["officer"]);
        $students = $this->progress->studentsWithProgress();
        $total = $this->courses->totalPublishedLevels();
        $title = "SMS";
        $active = "SMS";
        require __DIR__ . "/../views/officer/sms.php";
    }

    private function doSms(): void
    {
        $officer = require_login($this->conn, ["officer"]);
        require_post();
        $student = $this->users->find(input_int("student_id"));
        $mobile = input_text("mobile");

        if ($student === null || $student["role"] !== "student") {
            set_flash("err", "Student not found.");
        } elseif (check_mobile($mobile) !== "") {
            set_flash("err", check_mobile($mobile));
        } else {
            $done = $this->progress->doneCount((int) $student["id"]);
            $message = $student["name"] . " finished " . $done . " levels with " . $student["xp"] . " XP.";
            $this->sms->add((int) $officer["id"], $mobile, $message);
            write_log($this->conn, $officer, "SMS to " . $mobile . ": " . $message);
            set_flash("ok", "SMS queued (demo). No real SMS is sent.");
        }
        redirect("officer/sms");
    }
}
