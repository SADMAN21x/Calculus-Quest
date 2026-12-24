<?php
// Profile page for every role: details, picture, password, delete account.
class ProfileController
{
    private mysqli $conn;
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
        $this->users = new User($conn);
    }

    public function run(string $action): void
    {
        switch ($action) {
            case "index":         $this->index();         break;
            case "doUpdate":      $this->doUpdate();      break;
            case "doPassword":    $this->doPassword();    break;
            case "doPicture":     $this->doPicture();     break;
            case "doRemovePicture": $this->doRemovePicture(); break;
            case "doDelete":      $this->doDelete();      break;
            default:              not_found();
        }
    }

    private function index(): void
    {
        $user = require_login($this->conn);
        $this->show($user, [], []);
    }

    private function show(array $user, array $errors, array $old): void
    {
        if (count($old) === 0) {
            $old = ["profName" => $user["name"], "profEmail" => $user["email"]];
        }
        $me = $user;
        $title = "Profile";
        $active = "Profile";
        $scripts = ["forms.js"];
        require __DIR__ . "/../views/profile/index.php";
    }

    private function doUpdate(): void
    {
        $user = require_login($this->conn);
        require_post();
        $name = input_text("profName");
        $email = strtolower(input_text("profEmail"));

        $errors = [];
        if (check_name($name) !== "") $errors["profName"] = check_name($name);
        if (check_email($email) !== "") $errors["profEmail"] = check_email($email);
        if (!isset($errors["profEmail"]) && $this->users->emailTaken($email, (int) $user["id"])) {
            $errors["profEmail"] = "This email is already used.";
        }
        if (count($errors) > 0) {
            $this->show($user, $errors, ["profName" => $name, "profEmail" => $email]);
            return;
        }
        $this->users->updateProfile((int) $user["id"], $name, $email);
        write_log($this->conn, $user, "Updated profile");
        set_flash("ok", "Profile updated.");
        redirect("profile/index");
    }

    private function doPassword(): void
    {
        $user = require_login($this->conn);
        require_post();
        $old = input_raw("oldPass");
        $new = input_raw("newPassword");
        $confirm = input_raw("confirmPassword");

        $errors = [];
        if (check_required($old, "Current password") !== "") $errors["oldPass"] = check_required($old, "Current password");
        if (check_password($new) !== "") $errors["newPassword"] = check_password($new);
        if (check_confirm($confirm, $new) !== "") $errors["confirmPassword"] = check_confirm($confirm, $new);
        if (!isset($errors["oldPass"]) && !$this->users->verifyPassword((int) $user["id"], $old)) {
            $errors["oldPass"] = "Current password is wrong.";
        }
        if (count($errors) > 0) {
            $this->show($user, $errors, []);
            return;
        }
        $this->users->setPassword((int) $user["id"], $new);
        write_log($this->conn, $user, "Changed password");
        set_flash("ok", "Password updated.");
        redirect("profile/index");
    }

    private function doPicture(): void
    {
        $user = require_login($this->conn);
        require_post();
        $check = check_picture($_FILES["picture"] ?? null);
        if ($check["error"] !== "") {
            $this->show($user, ["picture" => $check["error"]], []);
            return;
        }

        $folder = __DIR__ . "/../uploads/profile/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
        $file = time() . "_" . $user["id"] . "." . $check["ext"];
        if (!move_uploaded_file($_FILES["picture"]["tmp_name"], $folder . $file)) {
            $this->show($user, ["picture" => "Could not save the picture."], []);
            return;
        }
        $this->deletePictureFile($user);
        $this->users->setPicture((int) $user["id"], $file);
        write_log($this->conn, $user, "Changed profile picture");
        set_flash("ok", "Picture updated.");
        redirect("profile/index");
    }

    private function doRemovePicture(): void
    {
        $user = require_login($this->conn);
        require_post();
        $this->deletePictureFile($user);
        $this->users->setPicture((int) $user["id"], null);
        set_flash("ok", "Picture removed.");
        redirect("profile/index");
    }

    // Removes the old picture file from the uploads folder
    private function deletePictureFile(array $user): void
    {
        $path = __DIR__ . "/../uploads/profile/" . basename((string) $user["picture"]);
        if (!empty($user["picture"]) && is_file($path)) {
            unlink($path);
        }
    }

    private function doDelete(): void
    {
        $user = require_login($this->conn);
        require_post();
        if ($user["role"] === "admin" && $this->users->countByRole("admin") <= 1) {
            set_flash("err", "You are the only admin, so this account cannot be deleted.");
            redirect("profile/index");
        }
        write_log($this->conn, $user, "Deleted own account");
        $this->deletePictureFile($user);
        $this->users->delete((int) $user["id"]);

        end_session();
        session_start();                      // a new session, only to show one message
        session_regenerate_id(true);
        set_flash("ok", "Your account was deleted.");
        redirect("auth/login");
    }
}
