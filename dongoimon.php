<?php
require_once "config.php";
session_start();

/* ===============================
   CHẶN TRUY CẬP KHI CHƯA LOGIN (ADMIN)
================================ */
if (!isset($_SESSION['admin']) && ($_GET['action'] ?? '') === 'bep') {
    header("Location: login.php");
    exit;
}

/* ===============================
   API JSON
================================ */
if (isset($_GET['action']) && $_GET['action'] !== 'bep') {
    header("Content-Type: application/json; charset=UTF-8");
}

$action = $_GET['action'] ?? "";

/* ===============================
   1. KHÁCH TẠO ĐƠN
================================ */
if ($action === "create") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || empty($data['ban']) || empty($data['items'])) {
        echo json_encode(["success" => false]);
        exit;
    }

    $banSo = intval($data['ban']);
    $ban = $conn->query("SELECT id FROM ban WHERE so_ban=$banSo")->fetch_assoc();
    if (!$ban) {
        echo json_encode(["success" => false]);
        exit;
    }

    $conn->query("INSERT INTO don_hang(ban_id, trang_thai) VALUES ({$ban['id']},'moi')");
    $don_id = $conn->insert_id;

    foreach ($data['items'] as $i) {
        $mon = intval($i['id']);
        $qty = intval($i['qty']);
        $gia = $conn->query("SELECT gia FROM mon_an WHERE id=$mon")->fetch_assoc();
        if (!$gia) continue;

        $conn->query("
            INSERT INTO chi_tiet_don_hang(don_hang_id, mon_an_id, so_luong, gia)
            VALUES ($don_id,$mon,$qty,{$gia['gia']})
        ");
    }

    echo json_encode(["success" => true, "order_id" => $don_id]);
    exit;
}

/* ===============================
   2. KHÁCH XEM TRẠNG THÁI
================================ */
if ($action === "status") {
    $banSo = intval($_GET['ban'] ?? 0);

    $r = $conn->query("
        SELECT dh.id, dh.trang_thai, dh.thoi_gian
        FROM don_hang dh
        JOIN ban b ON dh.ban_id=b.id
        WHERE b.so_ban=$banSo
        ORDER BY dh.id DESC
        LIMIT 1
    ")->fetch_assoc();

    if (!$r) {
        echo json_encode(["step" => 0]);
        exit;
    }

    $map = [
        "moi" => 1,
        "dang_lam" => 2,
        "hoan_thanh" => 3
    ];

    echo json_encode([
        "step" => $map[$r['trang_thai']],
        "order_id" => $r['id'],
        "time" => $r['thoi_gian']
    ]);
    exit;
}

/* ===============================
   3. BẾP CẬP NHẬT TRẠNG THÁI
================================ */
if ($action === "update") {
    $id = intval($_GET['id']);
    $s  = $_GET['s'];
    $conn->query("UPDATE don_hang SET trang_thai='$s' WHERE id=$id");
    header("Location: dongoimon.php?action=bep");
    exit;
}

/* ===============================
   4. GIAO DIỆN NHÀ BẾP (ADMIN)
================================ */
if ($action === "bep") {

$ds = $conn->query("
    SELECT dh.id, dh.trang_thai, b.so_ban, dh.thoi_gian
    FROM don_hang dh
    JOIN ban b ON dh.ban_id=b.id
    WHERE dh.trang_thai!='hoan_thanh'
    ORDER BY dh.id DESC
");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhà bếp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid">
<div class="row">
<div class="main-container d-flex">

    <!-- SIDEBAR -->
    <nav class="sidebar d-flex flex-column p-3">
        <h5 class="text-center">MENU QUẢN LÝ</h5>
        <p class="text-center">👤 <?= $_SESSION['admin'] ?></p>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="trangchu.php">🏠 Trang chủ</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="ql_monan.php">🍽 Quản lý món ăn</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="ql_ban.php">🪑 Quản lý bàn</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="dongoimon.php?action=bep">🍳 Nhà bếp</a>
            </li>
        </ul>

        <hr>
        <a href="login.php" class="btn btn-danger w-100">🚪 Đăng xuất</a>
    </nav>

    <!-- NỘI DUNG -->
    <main class="content p-4 w-100">
        <h3 class="mb-4">🍳 KHU VỰC NHÀ BẾP</h3>

        <?php while ($d = $ds->fetch_assoc()): ?>
        <div class="card mb-3">
            <div class="card-body">

                <h5>🪑 Bàn <?= $d['so_ban'] ?></h5>
                <small class="text-muted"><?= $d['thoi_gian'] ?></small>

                <hr>

                <?php
                $ct = $conn->query("
                    SELECT ma.ten_mon, c.so_luong
                    FROM chi_tiet_don_hang c
                    JOIN mon_an ma ON c.mon_an_id=ma.id
                    WHERE c.don_hang_id=".$d['id']
                );
                while ($m = $ct->fetch_assoc()):
                ?>
                    • <?= $m['ten_mon'] ?> × <?= $m['so_luong'] ?><br>
                <?php endwhile; ?>

                <hr>

                <?php if ($d['trang_thai']=="moi"): ?>
                    <a class="btn btn-warning"
                       href="?action=update&id=<?= $d['id'] ?>&s=dang_lam">
                       Bắt đầu nấu
                    </a>
                <?php elseif ($d['trang_thai']=="dang_lam"): ?>
                    <a class="btn btn-success"
                       href="?action=update&id=<?= $d['id'] ?>&s=hoan_thanh">
                       Hoàn thành
                    </a>
                <?php endif; ?>

            </div>
        </div>
        <?php endwhile; ?>

    </main>

</div>
</div>
</div>

</body>
</html>

<?php } ?>
