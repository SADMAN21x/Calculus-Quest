<?php
// Validation rules. Every function returns an error message, or "" when the value is fine.
// (Week 9: validate = is it acceptable?  The rules are the same as the browser-side checks.)

function check_name(string $v): string
{
    if ($v === "") return "Name is required.";
    if (!preg_match("/^[A-Za-z ]+$/", $v)) return "Only letters and spaces are allowed.";
    if (strlen($v) < 3) return "Name must be at least 3 characters.";
    if (strlen($v) > 50) return "Name must be at most 50 characters.";
    return "";
}

function check_email(string $v): string
{
    if ($v === "") return "Email is required.";
    if (!filter_var($v, FILTER_VALIDATE_EMAIL) || strlen($v) > 150) return "Invalid email address.";
    return "";
}

function check_password(string $v): string
{
    if ($v === "") return "Password is required.";
    if (strlen($v) < 8) return "Password must be at least 8 characters.";
    if (strlen($v) > 72) return "Password must be at most 72 characters.";
    if (!preg_match("/[A-Z]/", $v)) return "Add at least one uppercase letter.";
    if (!preg_match("/[a-z]/", $v)) return "Add at least one lowercase letter.";
    if (!preg_match("/[0-9]/", $v)) return "Add at least one digit.";
    return "";
}

function check_confirm(string $v, string $password): string
{
    if ($v === "") return "Please confirm your password.";
    if ($v !== $password) return "Passwords do not match.";
    return "";
}

function check_text(string $v, string $label, int $min, int $max): string
{
    $len = strlen($v);
    if ($len === 0) return $label . " is required.";
    if ($len < $min) return $label . " must be at least " . $min . " characters.";
    if ($len > $max) return $label . " must be at most " . $max . " characters.";
    return "";
}

function check_required(string $v, string $label): string
{
    return $v === "" ? $label . " is required." : "";
}

// The value must be one of the allowed values
function check_choice(string $v, array $allowed, string $message): string
{
    foreach ($allowed as $item) {
        if ((string) $item === $v) {
            return "";
        }
    }
    return $message;
}

function check_mobile(string $v): string
{
    if ($v === "") return "Mobile number is required.";
    if (!preg_match("/^01[3-9][0-9]{8}$/", $v)) return "Enter 11 digits starting with 013 to 019.";
    return "";
}

// Week 9 upload rule: check the error code, the size and the file type.
// Returns ["error" => message or "", "ext" => jpg, png or gif]
function check_picture(?array $file): array
{
    $none = ["error" => "", "ext" => ""];
    if ($file === null || $file["error"] === UPLOAD_ERR_NO_FILE) {
        $none["error"] = "Choose a picture first.";
        return $none;
    }
    if ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE || $file["size"] > 150 * 1024) {
        $none["error"] = "Picture must be smaller than 150 KB.";
        return $none;
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        $none["error"] = "Picture upload failed. Try again.";
        return $none;
    }
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if ($ext !== "jpg" && $ext !== "jpeg" && $ext !== "png" && $ext !== "gif") {
        $none["error"] = "Only JPG, PNG or GIF pictures are allowed.";
        return $none;
    }
    // look inside the file: a renamed text file is not an image
    if (@getimagesize($file["tmp_name"]) === false) {
        $none["error"] = "This file is not a real JPG, PNG or GIF picture.";
        return $none;
    }
    return ["error" => "", "ext" => $ext];
}
