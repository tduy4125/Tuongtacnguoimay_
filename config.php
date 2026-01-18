<?php
$host = "localhost";
$db   = "etmatumihosting_ql_quan_an";
$user = "etmatumihosting_root";
$pass = "Admin@12345";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Lỗi kết nối database: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
