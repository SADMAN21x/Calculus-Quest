<?php
// System logs: who did what. Only the newest 150 are kept.
class ActivityLog
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function add(?array $user, string $message): void
    {
        $userId = $user["id"] ?? null;
        $name = $user["name"] ?? "-";
        $role = $user["role"] ?? "-";
        db_run(
            $this->conn,
            "INSERT INTO system_logs (user_id, user_name, role, message) VALUES (?, ?, ?, ?)",
            [$userId, $name, $role, substr($message, 0, 250)]
        );

        // keep only the newest 150 rows
        $rows = db_all($this->conn, "SELECT id FROM system_logs ORDER BY id DESC");
        if (count($rows) > 150) {
            db_run($this->conn, "DELETE FROM system_logs WHERE id <= ?", [$rows[150]["id"]]);
        }
    }

    public function recent(int $limit): array
    {
        $list = [];
        foreach (db_all($this->conn, "SELECT * FROM system_logs ORDER BY id DESC") as $row) {
            if (count($list) < $limit) {
                $list[] = $row;
            }
        }
        return $list;
    }
}
