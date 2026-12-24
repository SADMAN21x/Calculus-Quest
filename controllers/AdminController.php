<?php
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/../models/AssignedTask.php";

// Admin: dashboard, users, content, assigning tasks, system logs.
class AdminController
{
    private mysqli $conn;
    private User $users;
    private Course $courses;
    private AssignedTask $assigned;
    private ActivityLog $logs;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->users = new User($conn);
        $this->courses = new Course($conn);
        $this->assigned = new AssignedTask($conn);
        $this->logs = new ActivityLog($conn);
    }

    // Only run() can be reached from the URL. Every other method is private.
    public function run(string $action): void
    {
        switch ($action) {
            case "dashboard":       $this->dashboard();       break;
            case "users":           $this->showUsers([], []); break;
            case "doAddUser":       $this->doAddUser();       break;
            case "doChangeRole":    $this->doChangeRole();    break;
            case "doDeleteUser":    $this->doDeleteUser();    break;
            case "content":         $this->content();         break;
            case "doRenameCourse":  $this->doRenameCourse();  break;
            case "doDeleteCourse":  $this->doDeleteCourse();  break;
            case "tasks":           $this->showTasks([], []); break;
            case "doAssign":        $this->doAssign();        break;
            case "logs":            $this->logPage();         break;
            default:                not_found();
        }
    }

    private function dashboard(): void
    {
        $user = require_login($this->conn, ["admin"]);
        $totalUsers = $this->users->countAll();
        $students = $this->users->countByRole("student");
        $teachers = $this->users->countByRole("teacher");
        $officers = $this->users->countByRole("officer");
        $logs = $this->logs->recent(6);
        $title = "Admin Dashboard";
        $active = "Dashboard";
        require __DIR__ . "/../views/admin/dashboard.php";
    }

    /* ================= users ================= */

    private function showUsers(array $errors, array $old): void
    {
        $me = require_login($this->conn, ["admin"]);
        $user = $me;
        $users = $this->users->all();
        $title = "Users";
        $active = "Users";
        $scripts = ["forms.js"];
        require __DIR__ . "/../views/admin/users.php";
    }

    private function doAddUser(): void
    {
        $user = require_login($this->conn, ["admin"]);
        require_post();
        $name = input_text("newName");
        $email = strtolower(input_text("newEmail"));
        $role = input_text("newRole");
        $password = input_raw("newPass");

        $errors = [];
        if (check_name($name) !== "") $errors["newName"] = check_name($name);
        if (check_email($email) !== "") $errors["newEmail"] = check_email($email);
        if (check_choice($role, ["student", "teacher", "officer", "admin"], "Please select a role.") !== "") $errors["newRole"] = "Please select a role.";
        if (check_password($password) !== "") $errors["newPass"] = check_password($password);
        if (!isset($errors["newEmail"]) && $this->users->emailTaken($email)) {
            $errors["newEmail"] = "This email is already registered.";
        }
        if (count($errors) > 0) {
            $this->showUsers($errors, ["newName" => $name, "newEmail" => $email, "newRole" => $role]);
            return;
        }
        $this->users->create($name, $email, $password, $role);
        write_log($this->conn, $user, "Added a user");
        set_flash("ok", "User added.");
        redirect("admin/users");
    }

    private function doChangeRole(): void
    {
        $me = require_login($this->conn, ["admin"]);
        require_post();
        $target = $this->users->find(input_int("user_id"));
        $role = input_text("role");

        if ($target === null || check_choice($role, ["student", "teacher", "officer", "admin"], "x") !== "") {
            set_flash("err", "Could not change the role.");
        } elseif ((int) $target["id"] === (int) $me["id"]) {
            set_flash("err", "You cannot change your own role.");
        } else {
            $this->users->setRole((int) $target["id"], $role);
            write_log($this->conn, $me, "Changed a user role to " . $role);
        }
        redirect("admin/users");
    }

    private function doDeleteUser(): void
    {
        $me = require_login($this->conn, ["admin"]);
        require_post();
        $target = $this->users->find(input_int("user_id"));

        if ($target === null) {
            set_flash("err", "User not found.");
        } elseif ((int) $target["id"] === (int) $me["id"]) {
            set_flash("err", "You cannot delete your own account here.");
        } else {
            $path = __DIR__ . "/../uploads/profile/" . basename((string) $target["picture"]);
            if (!empty($target["picture"]) && is_file($path)) {
                unlink($path);
            }
            $this->users->delete((int) $target["id"]);
            write_log($this->conn, $me, "Deleted a user");
        }
        redirect("admin/users");
    }

    /* ================= content ================= */

    private function content(): void
    {
        $user = require_login($this->conn, ["admin"]);
        $courses = $this->courses->allWithLevelCount();
        $title = "Content";
        $active = "Content";
        require __DIR__ . "/../views/admin/content.php";
    }

    private function doRenameCourse(): void
    {
        $user = require_login($this->conn, ["admin"]);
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
        redirect("admin/content");
    }

    private function doDeleteCourse(): void
    {
        $user = require_login($this->conn, ["admin"]);
        require_post();
        if ($this->courses->find(input_int("course_id")) !== null) {
            $this->courses->delete(input_int("course_id"));
            write_log($this->conn, $user, "Deleted a course");
        }
        redirect("admin/content");
    }

    /* ================= tasks for teachers ================= */

    private function showTasks(array $errors, array $old): void
    {
        $user = require_login($this->conn, ["admin"]);
        $teachers = $this->users->teachers();
        $tasks = $this->assigned->everything();
        $title = "Tasks";
        $active = "Tasks";
        $scripts = ["forms.js"];
        require __DIR__ . "/../views/admin/tasks.php";
    }

    private function doAssign(): void
    {
        $user = require_login($this->conn, ["admin"]);
        require_post();
        $teacherId = input_text("assignTeacher");
        $text = input_text("assignText");
        $teacherIds = [];
        foreach ($this->users->teachers() as $t) {
            $teacherIds[] = $t["id"];
        }

        $errors = [];
        if (check_choice($teacherId, $teacherIds, "Please select a teacher.") !== "") $errors["assignTeacher"] = "Please select a teacher.";
        if (check_text($text, "Task", 5, 100) !== "") $errors["assignText"] = check_text($text, "Task", 5, 100);
        if (count($errors) > 0) {
            $this->showTasks($errors, ["assignTeacher" => $teacherId, "assignText" => $text]);
            return;
        }
        $this->assigned->assign((int) $user["id"], (int) $teacherId, $text);
        $teacher = $this->users->find((int) $teacherId);
        write_log($this->conn, $user, "Assigned a task to " . ($teacher["name"] ?? "a teacher"));
        redirect("admin/tasks");
    }

    /* ================= logs ================= */

    private function logPage(): void
    {
        $user = require_login($this->conn, ["admin"]);
        $logs = $this->logs->recent(150);
        $title = "System Logs";
        $active = "System Logs";
        require __DIR__ . "/../views/admin/logs.php";
    }
}
