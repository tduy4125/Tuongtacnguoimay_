<?php
include_once "config.php";

/* ===== LẤY ID MÓN & SỐ BÀN ===== */
$idMon = $_GET['id'] ?? null;
$soBan = $_GET['ban'] ?? '--';

if (!$idMon || !is_numeric($idMon)) {
    echo "Món ăn không tồn tại!";
    exit;
}

$idMon = (int)$idMon;

/* ===== LẤY THÔNG TIN MÓN ===== */
$sql = "SELECT * FROM mon_an WHERE id = $idMon AND trang_thai = 'con'";
$res = mysqli_query($conn, $sql);
$mon = mysqli_fetch_assoc($res);

if (!$mon) {
    echo "Món ăn không tồn tại hoặc đã hết!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <link rel="stylesheet" href="app.css">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title><?= htmlspecialchars($mon['ten_mon']) ?></title>

  <style>
    :root { --primary:#FF4B3A; }
    body{margin:0;font-family:Inter,sans-serif;background:#eee;display:flex;justify-content:center;padding:20px}
    .iphone-detail{width:393px;height:852px;background:#fff;border-radius:40px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 20px 50px rgba(0,0,0,.1)}
    .product-header{height:40%;background:#FFF4E5;display:flex;align-items:center;justify-content:center;position:relative}
    .product-header img{width:100%;height:100%;object-fit:cover}
    .back-btn{position:absolute;top:50px;left:20px;width:45px;height:45px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#000;font-size:22px;font-weight:700}
    .product-body{flex:1;background:#fff;border-radius:35px 35px 0 0;margin-top:-35px;padding:30px 25px}
    .p-name{font-size:26px;font-weight:800;margin:0}
    .p-price{color:var(--primary);font-size:24px;font-weight:800;margin:10px 0}
    .description{color:#888;font-size:14px;line-height:1.6}
    .quantity-control{display:flex;align-items:center;gap:20px;margin:25px 0}
    .qty-btn{width:40px;height:40px;border:1.5px solid #ddd;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;cursor:pointer}
    .qty-val{font-size:18px;font-weight:700;min-width:30px;text-align:center}
    .footer-action{padding:20px 25px 40px}
    .main-btn{background:var(--primary);color:#fff;width:100%;padding:20px;border:none;border-radius:20px;font-size:17px;font-weight:700;cursor:pointer}
  </style>
</head>

<body>

<div class="iphone-detail">

  <div class="product-header">
    <a href="javascript:history.back()" class="back-btn">‹</a>
    <?php if ($mon['hinh_anh']): ?>
      <img src="upload/<?= htmlspecialchars($mon['hinh_anh']) ?>">
    <?php else: ?>
      🍽
    <?php endif; ?>
  </div>

  <div class="product-body">
    <h1 class="p-name"><?= htmlspecialchars($mon['ten_mon']) ?></h1>
    <div class="p-price" id="price"><?= number_format($mon['gia']) ?>đ</div>
    <p class="description"><?= nl2br(htmlspecialchars($mon['mo_ta'])) ?></p>

    <div class="quantity-control">
      <div class="qty-btn" id="minus">-</div>
      <span class="qty-val" id="qty">01</span>
      <div class="qty-btn" id="plus">+</div>
    </div>
  </div>

  <div class="footer-action">
    <button class="main-btn" id="addBtn">
      Thêm vào giỏ hàng - <?= number_format($mon['gia']) ?>đ
    </button>
  </div>

</div>

<script>
  const ban = "<?= $soBan ?>";
  const CART_KEY = "cart_" + ban;

  const item = {
    id: <?= $mon['id'] ?>,
    name: "<?= addslashes($mon['ten_mon']) ?>",
    price: <?= $mon['gia'] ?>
  };

  let qty = 1;

  function render() {
    document.getElementById("qty").textContent = String(qty).padStart(2,"0");
    document.getElementById("addBtn").textContent =
      "Thêm vào giỏ hàng - " + (item.price * qty).toLocaleString("vi-VN") + "đ";
  }
  render();

  document.getElementById("minus").onclick = () => {
    qty = Math.max(1, qty - 1);
    render();
  };
  document.getElementById("plus").onclick = () => {
    qty++;
    render();
  };

  function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch { return []; }
  }

  function setCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  }

  // ✅ GIỐNG HỆT DẤU + Ở TRANGMENU
  document.getElementById("addBtn").onclick = () => {
    const cart = getCart();
    const found = cart.find(x => x.id === item.id);
    if (found) found.qty += qty;
    else cart.push({ ...item, qty });

    setCart(cart);

    // hiệu ứng nhẹ
    document.getElementById("addBtn").textContent = "Đã thêm ✔";
    setTimeout(render, 800);
  };
</script>

</body>
</html>
