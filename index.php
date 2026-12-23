<?php
// Entry point and router. Every request arrives here and this file only decides
// which controller should handle it. No HTML and no data in this file.
//   index.php                          -> login page (or your dashboard when you are logged in)
//   index.php?c=student&a=learn        -> StudentController, action "learn"
//   index.php?c=student&a=doPost       -> StudentController, action "doPost"  (POST only)
// Week 10: session_start() comes first, before any output.
// PHP keeps the session ID in a cookie named PHPSESSID.
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/validation.php";
require_once __DIR__ . "/models/User.php";
require_once __DIR__ . "/models/ActivityLog.php";
require_once __DIR__ . "/helpers.php";

$c = $_GET["c"] ?? "";
$a = $_GET["a"] ?? "";
if (!is_string($c) || !is_string($a)) {
    not_found();
}

if ($c === "") {
    go_home($conn);
}

switch ($c) {
    case "auth":
        require_once __DIR__ . "/controllers/AuthController.php";
        $controller = new AuthController($conn);
        break;
    case "profile":
        require_once __DIR__ . "/controllers/ProfileController.php";
        $controller = new ProfileController($conn);
        break;
    case "student":
        require_once __DIR__ . "/controllers/StudentController.php";
        $controller = new StudentController($conn);
        break;
    case "teacher":
        require_once __DIR__ . "/controllers/TeacherController.php";
        $controller = new TeacherController($conn);
        break;
    case "admin":
        require_once __DIR__ . "/controllers/AdminController.php";
        $controller = new AdminController($conn);
        break;
    case "officer":
        require_once __DIR__ . "/controllers/OfficerController.php";
        $controller = new OfficerController($conn);
        break;
    default:
        not_found();
}

$controller->run($a);
