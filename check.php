<?php
require "config.php";

$ban = $_GET['ban'] ?? '';

if ($ban === '') {
    die("QR không hợp lệ");
}

// kiểm tra bàn tồn tại
$sql = "SELECT so_ban FROM ban WHERE so_ban = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ban);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    /* 🔥 DOMAIN THẬT */
    $BASE_URL = "https://onlyduy.id.vn";

    header(
        "Location: " .
        $BASE_URL .
        "/nguoimay/trangchaomung.html?ban=" .
        urlencode($ban)
    );
    exit;

} else {
    echo "<h2>❌ QR không hợp lệ hoặc bàn không tồn tại</h2>";
}
