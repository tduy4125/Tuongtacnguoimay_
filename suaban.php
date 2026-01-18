<?php
include_once "./config.php";

$id = $_GET['id']; // lấy id bàn

$soban = '';
$link_qr = '';

/* ===== LẤY DỮ LIỆU BÀN ===== */
$sql = "SELECT * FROM ban WHERE id='$id'";
$data = mysqli_query($conn, $sql);

if ($data && mysqli_num_rows($data) > 0) {
    $row = mysqli_fetch_assoc($data);
    $soban   = $row['so_ban'];
    $link_qr = $row['link_qr'];
}

/* ===== CẬP NHẬT ===== */
if (isset($_POST['btnLuu'])) {
    $soban   = $_POST['txtsoban'];
    $link_qr = $_POST['txtlinkqr'];

    if ($soban == '') {
        echo "<script>alert('Vui lòng nhập số bàn');</script>";
    } else {

        // kiểm tra trùng số bàn (trừ chính nó)
        $check = mysqli_query(
            $conn,
            "SELECT * FROM ban WHERE so_ban='$soban' AND id <> '$id'"
        );

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Số bàn đã tồn tại');</script>";
        } else {

            $sql = "UPDATE ban 
                    SET so_ban='$soban',
                        link_qr='$link_qr'
                    WHERE id='$id'";

            if (mysqli_query($conn, $sql)) {
                header("Location: ql_ban.php");
            } else {
                echo "<script>alert('Sửa thất bại');</script>";
            }
        }
    }
}

if (isset($_POST['btnBack'])) {
    header("Location: ql_ban.php");
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Bàn</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>SỬA BÀN</h3>

    <form method="post">
        <div class="form-group">
            <label>Số bàn</label>
            <input type="number" name="txtsoban" class="form-control"
                   value="<?php echo $soban ?>">
        </div>

        <div class="form-group mt-2">
            <label>Link QR</label>
            <?php if ($link_qr != '') { ?>
                <div class="mb-1">
                    <a href="<?php echo $link_qr ?>" target="_blank"
                       class="btn btn-sm btn-outline-primary">
                        📱 Xem QR hiện tại
                    </a>
                </div>
            <?php } ?>
            <input type="text" name="txtlinkqr" class="form-control"
                   value="<?php echo $link_qr ?>"
                   placeholder="https://...">
        </div>

        <div class="mt-3">
            <button type="submit" name="btnLuu" class="btn btn-primary">Lưu</button>
            <button type="submit" name="btnBack" class="btn btn-secondary">Trở về</button>
        </div>
    </form>
</div>
</body>
</html>
