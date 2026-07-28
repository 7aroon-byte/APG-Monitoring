<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "apg_monitoring_system";   // ⚠️ change if your DB name is different

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
