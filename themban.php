<?php 
include_once "./config.php";

$soban = '';

/* 🔥 DOMAIN QR */
$NGROK_URL = "https://shannan-nontuned-shamefully.ngrok-free.dev";

/* ===== LƯU BÀN ===== */
if (isset($_POST['btnLuu'])) {
    $soban = trim($_POST['txtsoban']);

    if ($soban == '') {
        echo "<script>alert('Vui lòng nhập số bàn');</script>";
    } else {

        // kiểm tra trùng số bàn
        $check = mysqli_query($conn, "SELECT * FROM ban WHERE so_ban = '$soban'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Số bàn đã tồn tại');</script>";
        } else {

            /* 🔥 TẠO LINK QR */
            $link_qr = $NGROK_URL . "/nguoimay/trangchaomung.html?ban=" . urlencode($soban);

            $sql = "INSERT INTO ban(so_ban, link_qr)
                    VALUES ('$soban', '$link_qr')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>
                        alert('Thêm bàn thành công & QR đã tạo');
                        window.location.href = 'ql_ban.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Thêm thất bại');</script>";
            }
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Bàn</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>

<body>
<div class="container mt-4">
    <h3>THÊM BÀN</h3>

    <form method="post">
        <div class="form-group">
            <label>Số bàn</label>
            <input type="number"
                   name="txtsoban"
                   class="form-control"
                   min="1"
                   value="<?= $soban ?>"
                   required>
        </div>

        <div class="alert alert-info mt-3">
            🔹 QR sẽ được tạo tự động sau khi lưu
        </div>

        <div class="mt-3">
            <button type="submit"
                    name="btnLuu"
                    class="btn btn-primary">
                Lưu
            </button>

            <!-- ✅ KHÔNG SUBMIT -->
            <button type="button"
                    class="btn btn-secondary"
                    onclick="window.location.href='ql_ban.php'">
                Trở về
            </button>
        </div>
    </form>
</div>
</body>
</html>
