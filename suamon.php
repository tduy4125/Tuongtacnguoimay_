<?php
include_once "./config.php";

$id = $_GET['id']; // lấy id món ăn

$tenmon = '';
$gia = '';
$hinhanh = '';
$mota = '';
$trangthai = 'con';

/* ===== LẤY DỮ LIỆU MÓN ĂN ===== */
$sql = "SELECT * FROM mon_an WHERE id='$id'";
$data = mysqli_query($conn, $sql);

if ($data && mysqli_num_rows($data) > 0) {
    $row = mysqli_fetch_assoc($data);
    $tenmon = $row['ten_mon'];
    $gia = $row['gia'];
    $hinhanh = $row['hinh_anh'];
    $mota = $row['mo_ta'];
    $trangthai = $row['trang_thai'];
}

/* ===== CẬP NHẬT ===== */
if (isset($_POST['btnLuu'])) {
    $tenmon = $_POST['txttenmon'];
    $gia = $_POST['txtgia'];
    $mota = $_POST['txtmota'];
    $trangthai = $_POST['ddltrangthai'];

    // upload ảnh mới (nếu có)
    if (isset($_FILES['hinhanh']) && $_FILES['hinhanh']['error'] == 0) {
        $target_dir = "upload/";
        $file_name = basename($_FILES['hinhanh']['name']);
        $target_file = $target_dir . $file_name;

        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','gif'];

        if (in_array($ext, $allow)) {
            move_uploaded_file($_FILES['hinhanh']['tmp_name'], $target_file);
            $hinhanh = $file_name;
        }
    }

    $sql = "UPDATE mon_an 
            SET ten_mon='$tenmon',
                gia='$gia',
                hinh_anh='$hinhanh',
                mo_ta='$mota',
                trang_thai='$trangthai'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ql_monan.php");
    } else {
        echo "<script>alert('Sửa thất bại');</script>";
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
    <title>Sửa Món Ăn</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>SỬA MÓN ĂN</h3>

    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Tên món</label>
            <input type="text" name="txttenmon" class="form-control" value="<?php echo $tenmon ?>">
        </div>

        <div class="form-group mt-2">
            <label>Giá</label>
            <input type="number" name="txtgia" class="form-control" value="<?php echo $gia ?>">
        </div>

        <div class="form-group mt-2">
            <label>Hình ảnh</label><br>
            <?php if($hinhanh!=''){ ?>
                <img src="upload/<?php echo $hinhanh ?>" width="80"><br>
            <?php } ?>
            <input type="file" name="hinhanh" class="form-control mt-1">
        </div>

        <div class="form-group mt-2">
            <label>Mô tả</label>
            <textarea name="txtmota" class="form-control"><?php echo $mota ?></textarea>
        </div>

        <div class="form-group mt-2">
            <label>Trạng thái</label>
            <select name="ddltrangthai" class="form-control">
                <option value="con" <?php if($trangthai=='con') echo 'selected'; ?>>Còn bán</option>
                <option value="het" <?php if($trangthai=='het') echo 'selected'; ?>>Hết món</option>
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
