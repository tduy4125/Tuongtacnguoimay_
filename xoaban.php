<?php
include_once "./config.php";

if (!isset($_GET['id'])) {
    header("Location: ql_ban.php");
    exit;
}

$id = $_GET['id'];

/* ===== KIỂM TRA BÀN TỒN TẠI ===== */
$check = mysqli_query($conn, "SELECT * FROM ban WHERE id='$id'");
if (mysqli_num_rows($check) == 0) {
    echo "<script>
            alert('Bàn không tồn tại');
            window.location='ql_ban.php';
          </script>";
    exit;
}

/* ===== XÓA BÀN ===== */
$sql = "DELETE FROM ban WHERE id='$id'";
if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Xóa bàn thành công');
            window.location='ql_ban.php';
          </script>";
} else {
    echo "<script>
            alert('Xóa thất bại');
            window.location='ql_ban.php';
          </script>";
}

mysqli_close($conn);
?>
