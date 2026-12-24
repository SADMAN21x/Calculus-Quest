<?php
// Daily tasks that an admin gives to a teacher.
class AssignedTask
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function assign(int $adminId, int $teacherId, string $text): void
    {
        db_run($this->conn, "INSERT INTO assigned_tasks (admin_id, teacher_id, task_text) VALUES (?, ?, ?)", [$adminId, $teacherId, $text]);
    }

    public function everything(): array
    {
        $names = user_names($this->conn);
        $tasks = db_all($this->conn, "SELECT * FROM assigned_tasks ORDER BY id DESC");
        foreach ($tasks as $i => $t) {
            $tasks[$i]["teacher"] = $names[$t["teacher_id"]] ?? null;
        }
        return $tasks;
    }

    public function forTeacher(int $teacherId): array
    {
        $tasks = db_all($this->conn, "SELECT * FROM assigned_tasks WHERE teacher_id = ? ORDER BY id DESC", [$teacherId]);
        foreach ($tasks as $i => $t) {
            $tasks[$i]["day"] = substr($t["created_at"], 0, 10);
        }
        return $tasks;
    }

    public function pendingCount(int $teacherId): int
    {
        return count(db_all($this->conn, "SELECT id FROM assigned_tasks WHERE teacher_id = ? AND status = 'Pending'", [$teacherId]));
    }

    // Only the teacher the task was given to can finish it
    public function complete(int $id, int $teacherId): bool
    {
        return db_run($this->conn, "UPDATE assigned_tasks SET status = 'Done' WHERE id = ? AND teacher_id = ?", [$id, $teacherId]) > 0;
    }
}
