<?php
class Complaint
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // The three statuses an officer can choose
    public function statuses(): array
    {
        return ["Pending", "In Progress", "Resolved"];
    }

    public function create(int $userId, string $body): void
    {
        db_run($this->conn, "INSERT INTO complaint_reports (user_id, body) VALUES (?, ?)", [$userId, $body]);
    }

    public function forUser(int $userId): array
    {
        return db_all($this->conn, "SELECT * FROM complaint_reports WHERE user_id = ? ORDER BY id DESC", [$userId]);
    }

    public function allWithStudent(): array
    {
        $names = user_names($this->conn);
        $list = db_all($this->conn, "SELECT * FROM complaint_reports ORDER BY id DESC");
        foreach ($list as $i => $c) {
            $list[$i]["student"] = $names[$c["user_id"]] ?? null;
        }
        return $list;
    }

    public function find(int $id): ?array
    {
        return db_one($this->conn, "SELECT * FROM complaint_reports WHERE id = ?", [$id]);
    }

    public function setStatus(int $id, string $status): void
    {
        db_run($this->conn, "UPDATE complaint_reports SET status = ? WHERE id = ?", [$status, $id]);
    }

    public function counts(): array
    {
        $counts = ["Total" => 0, "Pending" => 0, "In Progress" => 0, "Resolved" => 0];
        foreach (db_all($this->conn, "SELECT status FROM complaint_reports") as $row) {
            $counts[$row["status"]] = $counts[$row["status"]] + 1;
            $counts["Total"] = $counts["Total"] + 1;
        }
        return $counts;
    }
}
