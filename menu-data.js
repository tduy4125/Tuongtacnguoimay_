// menu-data.js
window.MENU_DB = {
  // ===== MÓN CHÍNH (trangmenu) =====
  "pho-bo":      { id:"pho-bo",      name:"Phở Bò Tái Lăn",     price:65000,  emoji:"🍜", bg:"#F0F9FF", desc:"Phở bò nóng hổi, nước dùng đậm đà.", category:"monchinh" },
  "bun-cha":     { id:"bun-cha",     name:"Bún Chả Hà Nội",     price:55000,  emoji:"🍜", bg:"#FFF4E5", desc:"Bún chả thơm ngon, chuẩn vị Hà Nội.", category:"monchinh" },
  "com-tam":     { id:"com-tam",     name:"Cơm Tấm Sườn Bì",    price:50000,  emoji:"🍚", bg:"#E8FFF1", desc:"Cơm tấm sườn bì, ăn kèm nước mắm.", category:"monchinh" },
  "ga-nuong":    { id:"ga-nuong",    name:"Gà Nướng Mật Ong",   price:75000,  emoji:"🍗", bg:"#FFE5EC", desc:"Gà nướng thơm, vị mật ong ngọt nhẹ.", category:"monchinh" },
  "lau-thai":    { id:"lau-thai",    name:"Lẩu Thái Hải Sản",   price:199000, emoji:"🍲", bg:"#FFE8E5", desc:"Lẩu Thái chua cay, hải sản hấp dẫn.", category:"monchinh" },
  "mi-xao":      { id:"mi-xao",      name:"Mì Xào Hải Sản",     price:69000,  emoji:"🍝", bg:"#F0F9FF", desc:"Mì xào dai ngon, nhiều hải sản.", category:"monchinh" },
  "ca-kho":      { id:"ca-kho",      name:"Cá Kho Tộ",          price:80000,  emoji:"🐟", bg:"#EFE5FF", desc:"Cá kho đậm đà, ăn với cơm rất hợp.", category:"monchinh" },
  "bo-luc-lac":  { id:"bo-luc-lac",  name:"Bò Lúc Lắc",         price:89000,  emoji:"🥩", bg:"#FFF4E5", desc:"Bò mềm thơm, xào vừa tới.", category:"monchinh" },
  "tom-chien":   { id:"tom-chien",   name:"Tôm Chiên Xù",       price:95000,  emoji:"🍤", bg:"#E8FFF1", desc:"Tôm chiên giòn rụm, ăn kèm sốt.", category:"monchinh" },

  // ===== TRÁNG MIỆNG (trangmieng) =====
  "banh-flan":      { id:"banh-flan",      name:"Bánh Flan Caramel",  price:25000, emoji:"🍮", bg:"#FFF4E5", desc:"Bánh flan mềm mịn, caramel thơm.", category:"trangmieng" },
  "kem-trai-cay":   { id:"kem-trai-cay",   name:"Kem Trái Cây",       price:45000, emoji:"🍨", bg:"#F0F9FF", desc:"Kem mát lạnh kết hợp trái cây.", category:"trangmieng" },
  "dau-tay-kem":    { id:"dau-tay-kem",    name:"Dâu Tây Kem Tươi",   price:50000, emoji:"🍰", bg:"#FFE5EC", desc:"Dâu tươi + kem tươi béo ngậy.", category:"trangmieng" },
  "rau-cau":        { id:"rau-cau",        name:"Rau Câu Trái Cây",   price:20000, emoji:"🍇", bg:"#EFE5FF", desc:"Rau câu dai nhẹ, trái cây tươi.", category:"trangmieng" },
  "che-khuc-bach":  { id:"che-khuc-bach",  name:"Chè Khúc Bạch",      price:35000, emoji:"🍧", bg:"#E8FFF1", desc:"Chè thanh mát, khúc bạch béo nhẹ.", category:"trangmieng" },

  // ===== ĐỒ UỐNG (uong) =====
  "tra-dao":     { id:"tra-dao",     name:"Trà Đào Cam Sả",      price:39000, emoji:"🍑", bg:"#FFF4E5", desc:"Trà đào thơm, cam sả thanh mát.", category:"douong" },
  "tra-chanh":   { id:"tra-chanh",   name:"Trà Chanh Mật Ong",   price:25000, emoji:"🍋", bg:"#F0F9FF", desc:"Chanh tươi + mật ong dịu nhẹ.", category:"douong" },
  "tra-sua":     { id:"tra-sua",     name:"Trà Sữa Trân Châu",   price:40000, emoji:"🧋", bg:"#FFE5EC", desc:"Trà sữa béo, trân châu dai ngon.", category:"douong" },
  "cafe-den":    { id:"cafe-den",    name:"Cà phê đen",          price:22000, emoji:"☕", bg:"#EFE5FF", desc:"Cà phê đen đậm vị, thơm nồng.", category:"douong" },
  "cafe-sua":    { id:"cafe-sua",    name:"Cà phê sữa",          price:28000, emoji:"🥛", bg:"#E8FFF1", desc:"Cà phê sữa ngọt dịu dễ uống.", category:"douong" },
  "nuoc-cam":    { id:"nuoc-cam",    name:"Nước Cam Tươi",       price:35000, emoji:"🍊", bg:"#E5F7FF", desc:"Cam tươi vắt nguyên chất, mát lạnh.", category:"douong" },

  // ===== KHAI VỊ (khaivi) =====
  "goi-cuon":      { id:"goi-cuon",      name:"Gỏi cuốn tôm thịt", price:35000, emoji:"🥗", bg:"#E8FFF1", desc:"Gỏi cuốn tươi ngon, tôm thịt đầy đặn.", category:"khaivi" },
  "nem-chua-ran":  { id:"nem-chua-ran",  name:"Nem chua rán",      price:45000, emoji:"🍢", bg:"#FFF4E5", desc:"Nem chua rán giòn, thơm hấp dẫn.", category:"khaivi" },
  "salad":         { id:"salad",         name:"Salad cá ngừ",      price:55000, emoji:"🥬", bg:"#F0F9FF", desc:"Salad thanh nhẹ, cá ngừ giàu dinh dưỡng.", category:"khaivi" },
};

window.getItemById = (id) => window.MENU_DB?.[id];
