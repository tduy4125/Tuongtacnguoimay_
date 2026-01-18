<?php 
include_once "./config.php";

$tenmon = '';
$gia = '';
$hinhanh = '';
$mota = '';
$trangthai = 'con';
$danh_muc_id = '';

// ===== LẤY DANH MỤC =====
$sql_dm = "SELECT * FROM danh_muc";
$dsDanhMuc = mysqli_query($conn, $sql_dm);

if (isset($_POST['btnLuu'])) {
    $tenmon = $_POST['txttenmon'];
    $gia = $_POST['txtgia'];
    $mota = $_POST['txtmota'];
    $trangthai = $_POST['ddltrangthai'];
    $danh_muc_id = $_POST['ddldanhmuc'];

    /* ===== UPLOAD ẢNH ===== */
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] == 0) {
        $hinhanh = basename($_FILES['hinhanh']['name']);
        $target_dir = "upload/";
        $target_file = $target_dir . $hinhanh;

        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','gif'];

        if (in_array($file_type, $allow)) {
            move_uploaded_file($_FILES['hinhanh']['tmp_name'], $target_file);
        } else {
            echo "<script>alert('Chỉ cho phép JPG, PNG, GIF');</script>";
            $hinhanh = '';
        }
    }

    /* ===== KIỂM TRA ===== */
    if ($tenmon == '' || $gia == '' || $danh_muc_id == '') {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
    } else {
        $sql = "INSERT INTO mon_an(ten_mon, gia, hinh_anh, mo_ta, trang_thai, danh_muc_id)
                VALUES ('$tenmon', '$gia', '$hinhanh', '$mota', '$trangthai', '$danh_muc_id')";
        $kq = mysqli_query($conn, $sql);

        if ($kq) {
            echo "<script>alert('Thêm món ăn thành công');</script>";
            $tenmon = $gia = $mota = '';
            $trangthai = 'con';
            $danh_muc_id = '';
        } else {
            echo "<script>alert('Thêm thất bại');</script>";
        }
    }
}

if (isset($_POST['btnBack'])) {
    header("Location: ql_monan.php");
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Món Ăn</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>THÊM MÓN ĂN</h3>
    <form method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label>Tên món ăn</label>
            <input type="text" name="txttenmon" class="form-control" value="<?= $tenmon ?>">
        </div>

        <div class="form-group mt-2">
            <label>Danh mục</label>
            <select name="ddldanhmuc" class="form-control">
                <option value="">-- Chọn danh mục --</option>
                <?php while ($dm = mysqli_fetch_assoc($dsDanhMuc)): ?>
                    <option value="<?= $dm['id'] ?>" 
                        <?= ($danh_muc_id == $dm['id']) ? 'selected' : '' ?>>
                        <?= $dm['ten_danh_muc'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group mt-2">
            <label>Giá</label>
            <input type="number" name="txtgia" class="form-control" value="<?= $gia ?>">
        </div>

        <div class="form-group mt-2">
            <label>Hình ảnh</label>
            <input type="file" name="hinhanh" class="form-control">
        </div>

        <div class="form-group mt-2">
            <label>Mô tả</label>
            <textarea name="txtmota" class="form-control"><?= $mota ?></textarea>
        </div>

        <div class="form-group mt-2">
            <label>Trạng thái</label>
            <select name="ddltrangthai" class="form-control">
                <option value="con" <?= ($trangthai=='con')?'selected':'' ?>>Còn bán</option>
                <option value="het" <?= ($trangthai=='het')?'selected':'' ?>>Hết món</option>
            </select>
        </div>

        <div class="mt-3">
            <button type="submit" name="btnLuu" class="btn btn-primary">Lưu</button>
            <button type="submit" name="btnBack" class="btn btn-secondary">Trở về</button>
        </div>

    </form>
</div>
</body>
</html>
