<?php
require_once __DIR__ . "/../models/PasswordReset.php";

// Login, register, forgot / reset password, logout.
class AuthController
{
    private mysqli $conn;
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->users = new User($conn);
    }

    // Only run() can be reached from the URL. Every other method is private.
    public function run(string $action): void
    {
        switch ($action) {
            case "login":      $this->login();      break;
            case "doLogin":    $this->doLogin();    break;
            case "doRegister": $this->doRegister(); break;
            case "doForgot":   $this->doForgot();   break;
            case "doReset":    $this->doReset();    break;
            case "checkEmail": $this->checkEmail(); break;
            case "logout":     $this->logout();     break;
            default:           not_found();
        }
    }

    // GET: the page with the four forms
    private function login(): void
    {
        if (current_user($this->conn) !== null) {
            go_home($this->conn);
        }
        $form = $_SESSION["auth_form"] ?? "loginForm";
        unset($_SESSION["auth_form"]);
        $this->showForms($form, [], []);
    }

    // $form says which of the four forms is visible
    private function showForms(string $form, array $errors, array $old): void
    {
        $user = null;
        $title = "Login";
        $scripts = ["forms.js", "auth.js", "ajax.js"];
        require __DIR__ . "/../views/auth/login.php";
    }

    private function doLogin(): void
    {
        require_post();
        $email = strtolower(input_text("loginEmail"));
        $password = input_raw("loginPassword");

        $errors = [];
        if (check_email($email) !== "") $errors["loginEmail"] = check_email($email);
        if (check_required($password, "Password") !== "") $errors["loginPassword"] = check_required($password, "Password");

        if (count($errors) === 0) {
            $user = $this->users->login($email, $password);
            if ($user === null) {
                $errors["loginPassword"] = "Wrong email or password.";
            } else {
                session_regenerate_id(true);
                $_SESSION["user_id"] = (int) $user["id"];
                write_log($this->conn, $user, "Logged in");
                redirect(dashboard_route($user["role"]));
            }
        }
        $this->showForms("loginForm", $errors, ["loginEmail" => $email]);
    }

    private function doRegister(): void
    {
        require_post();
        $name = input_text("regName");
        $email = strtolower(input_text("regEmail"));
        $role = input_text("regRole");
        $password = input_raw("regPassword");
        $confirm = input_raw("regConfirm");

        $errors = [];
        if (check_name($name) !== "") $errors["regName"] = check_name($name);
        if (check_email($email) !== "") $errors["regEmail"] = check_email($email);
        if (check_choice($role, ["student", "teacher", "officer"], "Please select a role.") !== "") $errors["regRole"] = "Please select a role.";
        if (check_password($password) !== "") $errors["regPassword"] = check_password($password);
        if (check_confirm($confirm, $password) !== "") $errors["regConfirm"] = check_confirm($confirm, $password);
        if (!isset($errors["regEmail"]) && $this->users->emailTaken($email)) {
            $errors["regEmail"] = "This email is already registered.";
        }

        if (count($errors) === 0) {
            $this->users->create($name, $email, $password, $role);
            set_flash("ok", "Account created. Please log in.");
            redirect("auth/login");
        }
        $this->showForms("registerForm", $errors, ["regName" => $name, "regEmail" => $email, "regRole" => $role]);
    }

    // AJAX: is this email free? Used while the register form is being filled in.
    private function checkEmail(): void
    {
        require_post();
        $email = strtolower(input_text("email"));
        if (check_email($email) !== "") {
            json_reply(["ok" => false, "message" => check_email($email)]);
        }
        if ($this->users->emailTaken($email)) {
            json_reply(["ok" => false, "message" => "This email is already registered."]);
        }
        json_reply(["ok" => true, "message" => ""]);
    }

    private function doForgot(): void
    {
        require_post();
        $email = strtolower(input_text("forgotEmail"));

        $errors = [];
        $user = null;
        if (check_email($email) !== "") {
            $errors["forgotEmail"] = check_email($email);
        } else {
            $user = $this->users->findByEmail($email);
            if ($user === null) {
                $errors["forgotEmail"] = "No account with this email.";
            }
        }

        if (count($errors) === 0) {
            // localhost cannot send email, so the token stays in this browser's session
            $resets = new PasswordReset($this->conn);
            $_SESSION["reset_token"] = $resets->createFor((int) $user["id"]);
            $_SESSION["auth_form"] = "resetForm";
            redirect("auth/login");
        }
        $this->showForms("forgotForm", $errors, ["forgotEmail" => $email]);
    }

    private function doReset(): void
    {
        require_post();
        $password = input_raw("resetPassword");
        $confirm = input_raw("resetConfirm");

        $errors = [];
        if (check_password($password) !== "") $errors["resetPassword"] = check_password($password);
        if (check_confirm($confirm, $password) !== "") $errors["resetConfirm"] = check_confirm($confirm, $password);
        if (count($errors) > 0) {
            $this->showForms("resetForm", $errors, []);
            return;
        }

        $resets = new PasswordReset($this->conn);
        $token = $_SESSION["reset_token"] ?? "";
        $userId = null;
        if (is_string($token) && $token !== "") {
            $userId = $resets->userFor($token);
        }
        if ($userId === null) {
            unset($_SESSION["reset_token"]);
            $this->showForms("forgotForm", ["forgotEmail" => "Reset session expired. Please enter your email again."], []);
            return;
        }

        $this->users->setPassword($userId, $password);
        $resets->consume($userId);
        unset($_SESSION["reset_token"]);
        set_flash("ok", "Password updated. Please log in.");
        redirect("auth/login");
    }

    private function logout(): void
    {
        $user = current_user($this->conn);
        if ($user !== null) {
            write_log($this->conn, $user, "Logged out");
        }
        end_session();
        redirect("auth/login");
    }
}
