<?php
session_start();

// Nếu chưa đăng nhập → đá về login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Gọi Món QR Code</title>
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
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="trangchu.php">🏠 Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ql_monan.php">🍽 Quản lý món ăn</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ql_ban.php">🪑 Quản lý bàn</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dongoimon.php?action=bep">🧾 Đơn gọi món</a>
                    </li>
                    <a href="login.php" class="btn btn-danger w-100 mt-2">🚪 Đăng xuất</a>

                   
                </ul>
                <hr>
               
            </nav>

            <!-- NỘI DUNG -->
            <main class="content p-4 w-100">

               

                <!-- GIỚI THIỆU -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="card-title">📌 Hệ thống gọi món bằng QR Code</h4>
                        <p class="card-text">
                            Khách hàng quét mã QR tại bàn để xem menu, gọi món trực tiếp.
                            Nhân viên và quản lý theo dõi đơn hàng theo thời gian thực.
                        </p>
                    </div>
                </div>

                <!-- CHỨC NĂNG NHANH -->
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5>🍽 Món ăn</h5>
                                <p>Thêm, sửa, xóa món ăn</p>
                                <a href="ql_monan.php" class="btn btn-primary">Quản lý</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5>🧾 Đơn gọi món</h5>
                                <p>Xem đơn từ khách</p>
                                <a href="dongoimon.php?action=bep" class="btn btn-success">Xem đơn</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5>📱 QR Code</h5>
                                <p>Tạo & quản lý QR theo bàn</p>
                                <a href="ql_ban.php" class="btn btn-warning">QR Code</a>
                            </div>
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>
</div>

</body>
</html>
