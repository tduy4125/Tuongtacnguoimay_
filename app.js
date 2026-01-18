(function () {
  // Chờ DOM sẵn sàng
  document.addEventListener("DOMContentLoaded", () => {
    
    // 1. LẤY THÔNG TIN BÀN
    const params = new URLSearchParams(location.search);
    const ban = params.get("ban") || localStorage.getItem("ban") || "--";
    localStorage.setItem("ban", ban); // Lưu lại để dùng nếu mất params

    const CART_KEY = `cart_${ban}`;

    // 2. CÁC HÀM XỬ LÝ GIỎ HÀNG (Dùng Array)
    function getCart() {
      try {
        return JSON.parse(localStorage.getItem(CART_KEY) || "[]");
      } catch {
        return [];
      }
    }

    function setCart(cart) {
      localStorage.setItem(CART_KEY, JSON.stringify(cart));
      updateCartUI();
    }

    function formatVND(n) {
      return Number(n).toLocaleString("vi-VN") + "đ";
    }

    function updateCartUI() {
      const cartFloat = document.getElementById("cartFloat");
      const cartCountEl = document.getElementById("cartCount");
      const cartTotalEl = document.getElementById("cartTotal");
      if (!cartFloat) return;

      const cart = getCart();
      const count = cart.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
      const total = cart.reduce((sum, item) => sum + (Number(item.qty) * Number(item.price)), 0);

      if (count > 0) {
        cartFloat.style.display = "flex";
        if (cartCountEl) cartCountEl.textContent = `${count} món đã chọn`;
        if (cartTotalEl) cartTotalEl.textContent = `${formatVND(total)} →`;
      } else {
        cartFloat.style.display = "none";
      }
    }

    // 3. EVENT DELEGATION: LẮNG NGHE CLICK TOÀN TRANG
    document.addEventListener("click", function (e) {
      const addBtn = e.target.closest(".add-btn");
      const minusBtn = e.target.closest(".minus-btn");

      // Nếu không bấm vào 2 nút này thì bỏ qua
      if (!addBtn && !minusBtn) return;

      // Chặn chuyển trang của thẻ <a> bao ngoài
      e.preventDefault();
      e.stopPropagation();

      const card = (addBtn || minusBtn).closest(".food-card");
      if (!card) return;

      const id = card.dataset.id;
      const name = card.dataset.name;
      const price = Number(card.dataset.price);

      let cart = getCart();
      let index = cart.findIndex((item) => item.id === id);

      if (addBtn) {
        // LOGIC NÚT CỘNG
        if (index === -1) {
          cart.push({ id, name, price, qty: 1 });
        } else {
          cart[index].qty++;
        }
      } else if (minusBtn) {
        // LOGIC NÚT TRỪ
        if (index !== -1) {
          cart[index].qty--;
          if (cart[index].qty <= 0) {
            cart.splice(index, 1); // Xóa khỏi giỏ nếu số lượng = 0
          }
        }
      }

      setCart(cart); // Lưu và cập nhật giao diện
    });

    // 4. CHUYỂN TRANG GIỎ HÀNG
    const cartFloat = document.getElementById("cartFloat");
    if (cartFloat) {
      cartFloat.addEventListener("click", () => {
        // Chuyển sang file giohang.php (hoặc .html tùy bạn đặt)
        location.href = `giohang.html?ban=${encodeURIComponent(ban)}`;
      });
    }

    // 5. ĐỒNG BỘ NẾU MỞ NHIỀU TAB
    window.addEventListener("storage", (e) => {
      if (e.key === CART_KEY) updateCartUI();
    });

    // Khởi tạo lần đầu
    updateCartUI();
  });
})();