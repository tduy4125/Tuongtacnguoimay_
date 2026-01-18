<?php
include_once "./config.php";

$id = '';
$so_ban = '';

// MẶC ĐỊNH
$sql = "SELECT * FROM ban ORDER BY so_ban ASC";

// TÌM KIẾM
if (isset($_POST['btnTimkiem'])) {
    $id     = $_POST['txtid'] ?? '';
    $so_ban = $_POST['txtsoban'] ?? '';

    $sql = "SELECT * FROM ban 
            WHERE id LIKE '%$id%' 
            AND so_ban LIKE '%$so_ban%'
            ORDER BY so_ban ASC";
}

$data = mysqli_query($conn, $sql);

// THÊM MỚI
if (isset($_POST['btnThemmoi'])) {
    header("Location: themban.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý bàn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="main-container d-flex">

            <!-- SIDEBAR -->
            <nav class="sidebar d-flex flex-column p-3">
                <h5 class="text-center">MENU QUẢN LÝ</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="trangchu.php">🏠 Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="ql_monan.php">🍽 Quản lý món ăn</a></li>
                    <li class="nav-item"><a class="nav-link active" href="ql_ban.php">🪑 Quản lý bàn</a></li>
                    <li class="nav-item"><a class="nav-link" href="dongoimon.php?action=bep">🧾 Đơn gọi món</a></li>
                    <a href="login.php" class="btn btn-danger w-100 mt-2">🚪 Đăng xuất</a>

                </ul>
                <hr>
            </nav>

            <!-- CONTENT -->
            <main class="content p-4 w-100">
                <h3 class="mb-3">🪑 QUẢN LÝ BÀN</h3>

                <!-- FORM TÌM KIẾM -->
                <form method="post" class="card p-3 mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <label>ID</label>
                            <input type="text" name="txtid" class="form-control" value="<?= htmlspecialchars($id) ?>">
                        </div>
                        <div class="col-md-4">
                            <label>Số bàn</label>
                            <input type="text" name="txtsoban" class="form-control" value="<?= htmlspecialchars($so_ban) ?>">
                        </div>
                        <div class="col-md-5 d-flex align-items-end">
                            <button class="btn btn-primary me-2" name="btnTimkiem">🔍 Tìm</button>
                            <button class="btn btn-success" name="btnThemmoi">➕ Thêm</button>
                        </div>
                    </div>
                </form>

                <!-- TABLE -->
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Số bàn</th>
                                    <th>QR Code</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if ($data && mysqli_num_rows($data) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td>Bàn <?= $row['so_ban'] ?></td>
                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick="xemQR(<?= $row['so_ban'] ?>)">
                                            📱 Xem QR
                                        </button>
                                    </td>
                                    <td>
                                        <a href="suaban.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-primary">✏️</a>
                                        <a href="xoaban.php?id=<?= $row['id'] ?>"
                                           onclick="return confirm('Xóa bàn này?')"
                                           class="btn btn-sm btn-danger">🗑</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4">Không có dữ liệu</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>
</div>

<!-- MODAL QR -->
<div class="modal fade" id="qrModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title" id="qrTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img id="qrImage" src="" class="img-fluid">
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function xemQR(soBan) {
    const url = "https://onlyduy.id.vn/nguoimay/trangchaomung.html?ban=" + soBan;

    document.getElementById("qrTitle").innerText = "QR Code - Bàn " + soBan;
    document.getElementById("qrImage").src =
        "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" +
        encodeURIComponent(url);

    new bootstrap.Modal(document.getElementById('qrModal')).show();
}
</script>

</body>
</html>
