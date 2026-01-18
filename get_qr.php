<?php
header("Content-Type: application/json; charset=UTF-8");

$ban = $_GET['ban'] ?? '';

if ($ban === '') {
    echo json_encode(["success" => false]);
    exit;
}

/* 🔥 NGROK DOMAIN DUY NHẤT */

/* 🔥 LINK QR */
$link = "https://onlyduy.id.vn/nguoimay/trangchaomung.html?ban=" . urlencode($ban);

echo json_encode([
    "success" => true,
    "link" => $link
]);