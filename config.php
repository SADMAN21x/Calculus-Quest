<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "calculus_quest";

date_default_timezone_set("Asia/Dhaka");


try {
    $conn = new mysqli($servername, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Connection failed: " . $e->getMessage());
}
