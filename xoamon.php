<?php
require "config.php";

/* 1. Kiểm tra id */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID không hợp lệ");
}

$id = intval($_GET['id']);

/* 2. Xóa món ăn (an toàn) */
$sql = "DELETE FROM mon_an WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$ok = $stmt->execute();

/* 3. Đóng kết nối */
$stmt->close();
$conn->close();

/* 4. Điều hướng */
if ($ok) {
    header("Location: ql_monan.php");
    exit;
} else {
    echo "❌ Xóa món thất bại";
}
