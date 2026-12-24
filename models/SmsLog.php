<?php
class SmsLog
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function add(int $officerId, string $mobile, string $message): void
    {
        db_run($this->conn, "INSERT INTO sms_log (officer_id, mobile, message) VALUES (?, ?, ?)", [$officerId, $mobile, $message]);
    }
}
