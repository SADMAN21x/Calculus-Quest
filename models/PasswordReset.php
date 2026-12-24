<?php
// Reset tokens. The database keeps only a hash, never the token itself.
class PasswordReset
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Makes a token that is valid for 30 minutes and returns it
    public function createFor(int $userId): string
    {
        db_run($this->conn, "DELETE FROM password_resets WHERE user_id = ?", [$userId]);
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 30 * 60);
        db_run(
            $this->conn,
            "INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)",
            [$userId, hash("sha256", $token), $expires]
        );
        return $token;
    }

    // The user id when the token is valid and not expired, otherwise null
    public function userFor(string $token): ?int
    {
        $row = db_one($this->conn, "SELECT user_id, expires_at FROM password_resets WHERE token_hash = ?", [hash("sha256", $token)]);
        if ($row === null || strtotime($row["expires_at"]) < time()) {
            return null;
        }
        return (int) $row["user_id"];
    }

    public function consume(int $userId): void
    {
        db_run($this->conn, "DELETE FROM password_resets WHERE user_id = ?", [$userId]);
    }
}
