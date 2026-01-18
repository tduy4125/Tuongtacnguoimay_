<?php
require_once "config.php";

/* ==========================
   XÓA MÓN ĂN
========================== */
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    $sqlDel = "DELETE FROM mon_an WHERE id = ?";
    $stmtDel = $conn->prepare($sqlDel);
    $stmtDel->bind_param("i", $delete_id);
    $stmtDel->execute();
    $stmtDel->close();

    header("Location: ql_monan.php");
    exit;
}

/* ==========================
   TÌM KIẾM
========================== */
$id  = $_POST['txtmasp'] ?? '';
$ten = $_POST['txttensp'] ?? '';

$sql = "SELECT mon_an.*, danh_muc.ten_danh_muc
        FROM mon_an
        LEFT JOIN danh_muc ON mon_an.danh_muc_id = danh_muc.id
        WHERE 1";

if ($id !== '') {
    $sql .= " AND mon_an.id LIKE '%$id%'";
}
if ($ten !== '') {
    $sql .= " AND mon_an.ten_mon LIKE '%$ten%'";
}

$data = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý món ăn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-fluid">
<div class="row">
<div class="d-flex">

<!-- ===== SIDEBAR ===== -->
<nav class="sidebar p-3" style="width:240px;background:#2c3e50;color:#fff;">
    <h5 class="text-center mb-4">MENU QUẢN LÝ</h5>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link text-white" href="trangchu.php">🏠 Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link text-warning fw-bold" href="ql_monan.php">🍽 Quản lý món ăn</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="ql_ban.php">🪑 Quản lý bàn</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="dongoimon.php?action=bep">🧾 Đơn gọi món</a></li>
                            <a href="login.php" class="btn btn-danger w-100 mt-2">🚪 Đăng xuất</a>

    </ul>
    <hr>
</nav>

<!-- ===== CONTENT ===== -->
<main class="flex-fill p-4">

<h3 class="mb-4">🍽 QUẢN LÝ MÓN ĂN</h3>

<!-- FORM TÌM KIẾM -->
<form method="post" class="card p-3 mb-4">
<div class="row">
    <div class="col-md-3">
        <label>ID món</label>
        <input type="text" name="txtmasp" class="form-control" value="<?= htmlspecialchars($id) ?>">
    </div>
    <div class="col-md-4">
        <label>Tên món</label>
        <input type="text" name="txttensp" class="form-control" value="<?= htmlspecialchars($ten) ?>">
    </div>
    <div class="col-md-5 d-flex align-items-end">
        <button class="btn btn-primary me-2" name="btnTimkiem">🔍 Tìm</button>
        <a href="themmonan.php" class="btn btn-success">➕ Thêm món</a>
    </div>
</div>
</form>

<!-- TABLE -->
<div class="card">
<div class="card-body">
<table class="table table-bordered table-hover align-middle text-center">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Tên món</th>
    <th>Hình ảnh</th>
    <th>Giá</th>
    <th>Danh mục</th>
    <th>Trạng thái</th>
    <th>Thao tác</th>
</tr>
</thead>
<tbody>

<?php if ($data && mysqli_num_rows($data) > 0): ?>
<?php while ($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['ten_mon']) ?></td>
    <td>
        <?php if (!empty($row['hinh_anh'])): ?>
            <img src="upload/<?= htmlspecialchars($row['hinh_anh']) ?>" width="60">
        <?php endif; ?>
    </td>
    <td><?= number_format($row['gia']) ?> đ</td>
    <td><?= $row['ten_danh_muc'] ?? 'Chưa phân loại' ?></td>
    <td>
        <?= $row['trang_thai'] === 'con'
            ? '<span class="badge bg-success">Còn bán</span>'
            : '<span class="badge bg-secondary">Hết món</span>' ?>
    </td>
    <td>
        <a href="suamon.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">✏️</a>
        <a href="ql_monan.php?delete_id=<?= $row['id'] ?>"
           onclick="return confirm('Bạn chắc chắn muốn xóa món này?')"
           class="btn btn-sm btn-danger">🗑</a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="7">Không có dữ liệu</td>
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

</body>
</html>
