<?php
// Everything about users: login data, profile, XP and streak rules.
class User
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function find(int $id): ?array
    {
        return db_one($this->conn, "SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return db_one($this->conn, "SELECT * FROM users WHERE email = ?", [strtolower($email)]);
    }

    public function emailTaken(string $email, int $exceptId = 0): bool
    {
        return db_one($this->conn, "SELECT id FROM users WHERE email = ? AND id <> ?", [strtolower($email), $exceptId]) !== null;
    }

    public function create(string $name, string $email, string $password, string $role): int
    {
        db_run(
            $this->conn,
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)",
            [$name, strtolower($email), password_hash($password, PASSWORD_DEFAULT), $role]
        );
        return $this->conn->insert_id;
    }

    // The user row when the email and password are right, otherwise null
    public function login(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if ($user === null || !password_verify($password, $user["password"])) {
            return null;
        }
        return $user;
    }

    public function verifyPassword(int $id, string $password): bool
    {
        $user = $this->find($id);
        return $user !== null && password_verify($password, $user["password"]);
    }

    public function setPassword(int $id, string $password): void
    {
        db_run($this->conn, "UPDATE users SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function updateProfile(int $id, string $name, string $email): void
    {
        db_run($this->conn, "UPDATE users SET name = ?, email = ? WHERE id = ?", [$name, strtolower($email), $id]);
    }

    public function setPicture(int $id, ?string $file): void
    {
        db_run($this->conn, "UPDATE users SET picture = ? WHERE id = ?", [$file, $id]);
    }

    public function setRole(int $id, string $role): void
    {
        db_run($this->conn, "UPDATE users SET role = ? WHERE id = ?", [$role, $id]);
    }

    public function delete(int $id): void
    {
        db_run($this->conn, "DELETE FROM users WHERE id = ?", [$id]);
    }

    public function all(): array
    {
        return db_all($this->conn, "SELECT id, name, email, role, picture FROM users ORDER BY id");
    }

    public function countByRole(string $role): int
    {
        return count(db_all($this->conn, "SELECT id FROM users WHERE role = ?", [$role]));
    }

    public function countAll(): int
    {
        return count(db_all($this->conn, "SELECT id FROM users"));
    }

    public function teachers(): array
    {
        return db_all($this->conn, "SELECT id, name FROM users WHERE role = 'teacher' ORDER BY name");
    }

    // The best students by XP (classroom leaderboard)
    public function leaderboard(int $limit): array
    {
        $students = db_all($this->conn, "SELECT id, name, xp, picture FROM users WHERE role = 'student' ORDER BY xp DESC, id");
        $top = [];
        foreach ($students as $s) {
            if (count($top) < $limit) {
                $top[] = $s;
            }
        }
        return $top;
    }

    // Business rule: XP goes up; the streak grows when you are active on consecutive days.
    public function award(int $id, int $xp): void
    {
        $user = $this->find($id);
        if ($user === null) {
            return;
        }
        $today = date("Y-m-d");
        $streak = (int) $user["streak"];
        if ($user["last_active"] !== $today) {
            if ($user["last_active"] === date("Y-m-d", strtotime("-1 day"))) {
                $streak = $streak + 1;
            } else {
                $streak = 1;
            }
        }
        db_run(
            $this->conn,
            "UPDATE users SET xp = xp + ?, streak = ?, last_active = ? WHERE id = ?",
            [$xp, $streak, $today, $id]
        );
    }

    public function addPractice(int $id, bool $correct): void
    {
        $right = $correct ? 1 : 0;
        db_run(
            $this->conn,
            "UPDATE users SET practice_answered = practice_answered + 1, practice_correct = practice_correct + ? WHERE id = ?",
            [$right, $id]
        );
    }
}
