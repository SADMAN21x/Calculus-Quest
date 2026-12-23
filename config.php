<?php
// Database connection: same style as the Week 12 slide (MySQLi, XAMPP defaults)
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "calculus_quest";

date_default_timezone_set("Asia/Dhaka");

// Since PHP 8.1 a failure throws a mysqli_sql_exception
try {
    $conn = new mysqli($servername, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}
