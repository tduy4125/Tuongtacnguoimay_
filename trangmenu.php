<?php 
include_once "config.php"; 

/* ===== LẤY DỮ LIỆU ===== */ 
$soBan = $_GET['ban'] ?? '--';
$tenDanhMuc = $_GET['dm'] ?? 'Món chính';
$keyword = $_GET['q'] ?? ''; 
$keyword = mysqli_real_escape_string($conn, $keyword);

/* ===== TRUY VẤN ===== */
$dsDanhMuc = mysqli_query($conn, "SELECT * FROM danh_muc"); 
$sql = "SELECT mon_an.* FROM mon_an 
        JOIN danh_muc ON mon_an.danh_muc_id = danh_muc.id 
        WHERE danh_muc.ten_danh_muc = '$tenDanhMuc'
        AND mon_an.trang_thai = 'con'
        AND mon_an.ten_mon LIKE '%$keyword%'";
$dsMon = mysqli_query($conn, $sql); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($tenDanhMuc) ?></title>
  <link rel="stylesheet" href="app.css">
  <style>
    .header{ padding:50px 20px 10px; background:#fff; position: sticky; top: 0; z-index: 100; }
    .search-bar{ background:#EFEEEE; padding:12px 20px; border-radius:25px; margin-top:15px; }
    .search-bar input{ width:100%; border:none; background:transparent; outline:none; }
    .categories{ display:flex; padding:10px; gap:20px; background:#fff; overflow-x: auto; }
    .cat-item{ color:#9A9A9D; padding:10px 5px; text-decoration:none; white-space:nowrap; border-bottom:2px solid transparent; }
    .cat-item.active{ color:var(--primary); border-bottom-color:var(--primary); font-weight:700; }
    .food-card{ background:#fff; border-radius:25px; padding:15px; margin:15px; display:flex; align-items:center; gap:15px; box-shadow:0 10px 20px rgba(0,0,0,.03); position: relative; }
    .food-link{ display: flex; flex: 1; text-decoration: none; color: inherit; align-items: center; gap: 15px; }
    .food-img{ width:70px; height:70px; border-radius:15px; overflow:hidden; background:#f2f2f2; }
    .food-img img{ width:100%; height:100%; object-fit:cover; }
    .food-info{ flex:1; }
    .food-name{ font-weight:800; font-size:16px; margin:0; }
    .food-price{ color:var(--primary); font-weight:800; }
    .controls{ display: flex; align-items: center; gap: 8px; }
    .add-btn, .minus-btn{ width:32px; height:32px; border-radius:10px; border:none; cursor:pointer; font-weight: bold; font-size: 18px; }
    .add-btn{ background:var(--primary); color:#fff; }
    .minus-btn{ background:#f0f0f0; color:#333; }
    .cart-float{ position:fixed; bottom:20px; left:20px; right:20px; background:var(--primary); color:#fff; padding:15px 25px; border-radius:30px; display:none; justify-content:space-between; align-items:center; box-shadow:0 10px 30px rgba(0,0,0,0.2); z-index: 1000; cursor: pointer; }
  </style>
</head>
<body>

<div class="app">
  <!-- HEADER -->
  <div class="header">
    <div style="display:flex;justify-content:space-between;align-items:center;">
      <span style="font-size:24px;font-weight:900;">Thực đơn</span>
      <div style="background:var(--primary);color:#fff;padding:5px 12px;border-radius:15px;font-size:12px;">
        BÀN <span id="badgeBan"><?= htmlspecialchars($soBan) ?></span>
      </div>
    </div>
    <form method="get" class="search-bar">
      <input type="hidden" name="dm" value="<?= htmlspecialchars($tenDanhMuc) ?>">
      <input type="hidden" name="ban" value="<?= htmlspecialchars($soBan) ?>">
      <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="🔍 Tìm <?= htmlspecialchars($tenDanhMuc) ?>...">
    </form>
  </div>

  <!-- CATEGORIES -->
  <div class="categories">
    <?php while($dm = mysqli_fetch_assoc($dsDanhMuc)): ?>
      <a class="cat-item <?= $tenDanhMuc == $dm['ten_danh_muc'] ? 'active' : '' ?>" 
         href="?dm=<?= urlencode($dm['ten_danh_muc']) ?>&ban=<?= urlencode($soBan) ?>">
        <?= htmlspecialchars($dm['ten_danh_muc']) ?>
      </a>
    <?php endwhile; ?>
  </div>

  <!-- FOOD LIST -->
  <div class="scroll-content">
    <?php while($mon = mysqli_fetch_assoc($dsMon)): ?>
    <div class="food-card" 
         data-id="<?= $mon['id'] ?>" 
         data-name="<?= htmlspecialchars($mon['ten_mon']) ?>" 
         data-price="<?= $mon['gia'] ?>">
      
      <a class="food-link" href="chitietmonan.php?id=<?= $mon['id'] ?>&ban=<?= urlencode($soBan) ?>">
        <div class="food-img">
          <?php if($mon['hinh_anh']): ?>
            <img src="upload/<?= htmlspecialchars($mon['hinh_anh']) ?>">
          <?php else: ?>🍽<?php endif; ?>
        </div>
        <div class="food-info">
          <p class="food-name"><?= htmlspecialchars($mon['ten_mon']) ?></p>
          <span class="food-price"><?= number_format($mon['gia']) ?>đ</span>
        </div>
      </a>

      <div class="controls">
        <button class="minus-btn" type="button">−</button>
        <button class="add-btn" type="button">+</button>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

  <!-- GIỎ HÀNG -->
  <div class="cart-float" id="cartFloat">
    <span id="cartCount">0 món đã chọn</span>
    <span id="cartTotal">0đ →</span>
  </div>
</div>

<script src="app.js"></script>
</body>
</html>