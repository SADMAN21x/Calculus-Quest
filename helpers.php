<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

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


function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function input_text(string $key): string
{
    $value = $_POST[$key] ?? $_GET[$key] ?? "";
    return is_string($value) ? test_input($value) : "";
}

function input_raw(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? $value : "";
}

function input_int(string $key): int
{
    return (int) input_text($key);
}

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


function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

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

function current_user(mysqli $conn): ?array
{
    if (!isset($_SESSION["user_id"])) {
        return null;
    }
    $users = new User($conn);
    $user = $users->find((int) $_SESSION["user_id"]);
    if ($user === null) {                 
        unset($_SESSION["user_id"]);
    }
    return $user;
}

function dashboard_route(string $role): string
{
    return $role . "/dashboard";
}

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

function write_log(mysqli $conn, ?array $user, string $message): void
{
    $logs = new ActivityLog($conn);
    $logs->add($user, $message);
}

function user_level(int $xp): int
{
    return (int) ($xp / 100) + 1;
}

function selected(array $old, string $key, string $value): string
{
    return (($old[$key] ?? "") === $value) ? " selected" : "";
}
