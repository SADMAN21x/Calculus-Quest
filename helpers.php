<?php
// Plain helper functions used by index.php, the controllers and the views.

/* ---------- output ---------- */

// Always escape what you print (Week 8 and Week 9: htmlspecialchars)
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// url("student/learn", ["level" => 3]) gives index.php?c=student&a=learn&level=3
function url(string $route, array $params = []): string
{
    $parts = explode("/", $route);
    $link = "index.php?c=" . $parts[0] . "&a=" . $parts[1];
    foreach ($params as $key => $value) {
        $link .= "&" . urlencode((string) $key) . "=" . urlencode((string) $value);
    }
    return $link;
}

function redirect(string $route, array $params = []): void
{
    header("Location: " . url($route, $params));
    exit;
}

function not_found(): void
{
    http_response_code(404);
    echo "Page not found.";
    exit;
}

/* ---------- AJAX and JSON (Week 12) ---------- */

// assets/js/ajax.js adds ajax=1 to the data it posts
function is_ajax(): bool
{
    return isset($_POST["ajax"]);
}

function json_reply(array $data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

/* ---------- input (Week 9: test_input) ---------- */

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// A text value from the form or the URL. Anything that is not text becomes "".
function input_text(string $key): string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? "";
    return is_string($value) ? test_input($value) : "";
}

// Passwords are not trimmed
function input_raw(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? $value : "";
}

function input_int(string $key): int
{
    return (int) input_text($key);
}

/* ---------- flash message (one message shown after a redirect) ---------- */

function set_flash(string $type, string $message): void
{
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

/* ---------- form token (Week 13: CSRF) ---------- */

function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Every POST form contains this hidden field
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

// Every action that changes data must be a POST with the right token
function require_post(): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        echo "This action needs a form submit (POST).";
        exit;
    }
    $token = $_POST["_token"] ?? "";
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        echo "403 Forbidden: the form token is missing or has expired. Go back and reload the page.";
        exit;
    }
}

/* ---------- who is logged in (Week 10: sessions) ---------- */

function current_user(mysqli $conn): ?array
{
    if (!isset($_SESSION["user_id"])) {
        return null;
    }
    $users = new User($conn);
    $user = $users->find((int) $_SESSION["user_id"]);
    if ($user === null) {                    // the account was deleted
        unset($_SESSION["user_id"]);
    }
    return $user;
}

function dashboard_route(string $role): string
{
    return $role . "/dashboard";
}

// The guard at the top of every protected action
function require_login(mysqli $conn, array $roles = []): array
{
    $user = current_user($conn);
    if ($user === null) {
        if (is_ajax()) {
            json_reply(["error" => "Please log in again."], 401);
        }
        redirect("auth/login");
    }
    if (count($roles) > 0 && !in_array($user["role"], $roles, true)) {
        redirect(dashboard_route($user["role"]));
    }
    return $user;
}

// Logout (Week 10): remove the variables, destroy the session, expire its cookie
function end_session(): void
{
    session_unset();
    session_destroy();
    setcookie("PHPSESSID", "", time() - 3600, "/");
}

function go_home(mysqli $conn): void
{
    $user = current_user($conn);
    if ($user !== null) {
        redirect(dashboard_route($user["role"]));
    }
    redirect("auth/login");
}

/* ---------- small helpers ---------- */

function write_log(mysqli $conn, ?array $user, string $message): void
{
    $logs = new ActivityLog($conn);
    $logs->add($user, $message);
}

function user_level(int $xp): int
{
    return (int) ($xp / 100) + 1;
}

// " selected" when the old value of a <select> matches this option
function selected(array $old, string $key, string $value): string
{
    return (($old[$key] ?? "") === $value) ? " selected" : "";
}
