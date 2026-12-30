<?php
require_once 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
$displayName=getDisplayName();
$cartCount=getCartCount();
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Câu chuyện — Chợ Gia Dụng</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,ital,wght@9..144,0,600;9..144,0,700;9..144,1,600&family=Inter:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
:root{--paper:#fdf8f1;--paper2:#f5ece0;--line:#eadfd1;--ink:#1c1916;--muted:#7a6e60;--terracotta:#c45b2f;--cream:#fffaf3}
*{font-family:'Inter',system-ui,sans-serif}
.serif{font-family:'Fraunces',serif;letter-spacing:-.02em}
.script{font-family:'Instrument Serif',serif}
body{background:var(--paper);color:var(--ink)}
.header{background:rgba(253,248,241,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
.topbar{background:var(--ink);color:#f5ece0}
.pill{border:1px solid var(--line);background:var(--cream);border-radius:999px}
.btn-terra{background:var(--terracotta);color:white;border-radius:999px;transition:.2s}
.btn-terra:hover{background:#a84522}
.card{background:white;border:1px solid var(--line);border-radius:22px}
</style>
<link rel="stylesheet" href="assets/theme.css">
<link rel="preload" as="image" href="assets/img/about-hero.jpg" fetchpriority="high">
</head>
<body class="antialiased">
<div class="topbar text-[11px] tracking-[.14em] uppercase"><div class="max-w-[1280px] mx-auto px-4 py-[10px] text-center">Xưởng mở cửa T2–T7 · 9h–18h · Bát Tràng, Gia Lâm, Hà Nội</div></div>
<header class="header sticky top-0 z-40">
  <div class="max-w-[1280px] mx-auto px-4 py-4 flex items-center gap-6">
    <a href="index.php" class="flex items-center gap-3 shrink-0"><span class="w-10 h-10 rounded-full bg-[#1c1916] text-[#fdf8f1] grid place-items-center font-bold">cg</span><span class="serif text-[20px] font-bold">Chợ Gia Dụng</span></a>
    <nav class="hidden lg:flex items-center gap-6 text-sm ml-6"><a href="index.php" class="hover:text-black/60">Trang chủ</a><a href="shop.php" class="hover:text-black/60">Chợ</a><a href="about.php" class="font-semibold underline underline-offset-8">Câu chuyện</a><a href="term.php" class="hover:text-black/60">Điều khoản</a></nav>
    <div class="ml-auto flex items-center gap-2">
    <div class="relative group">
      <button class="hidden md:inline-flex items-center gap-2 pill h-10 px-4 text-sm">
        <i class="fa-regular fa-user"></i><span class="max-w-[110px] truncate"><?php echo $displayName; ?></span>
        <i class="fa-solid fa-chevron-down text-[10px] opacity-40"></i>
      </button>
      <div class="hidden group-hover:block absolute right-0 top-[44px] bg-white border border-[var(--line)] rounded-2xl shadow-xl w-56 overflow-hidden z-50">
        <?php if(isLoggedIn()): ?>
          <a href="profile.php" class="flex items-center gap-2.5 px-4 py-3 text-sm hover:bg-[var(--paper)]"><i class="fa-regular fa-user text-xs opacity-50"></i>Tài khoản của tôi</a>
          <?php if(isAdmin()): ?><a href="admin.php" class="flex items-center gap-2.5 px-4 py-3 text-sm font-medium hover:bg-[var(--paper)]"><i class="fa-solid fa-shield-halved text-xs"></i>Trang quản trị</a><?php endif; ?>
          <a href="logout.php" class="block px-4 py-3 text-sm text-[var(--terracotta)] hover:bg-[var(--paper)] border-t border-[var(--line)]">Đăng xuất</a>
        <?php else: ?>
          <a href="login.php" class="block px-4 py-3 text-sm hover:bg-[var(--paper)]">Đăng nhập</a>
          <a href="register.php" class="block px-4 py-3 text-sm hover:bg-[var(--paper)]">Tạo tài khoản</a>
        <?php endif; ?>
      </div>
    </div>
      <a href="cart.php" class="pill h-10 px-4 flex items-center gap-2 text-sm font-medium"><i class="fa-solid fa-bag-shopping"></i>Giỏ<span class="bg-[var(--terracotta)] text-white text-xs min-w-[20px] h-5 grid place-items-center rounded-full px-1.5"><?php echo $cartCount; ?></span></a>
      <a href="shop.php" class="hidden lg:inline-flex btn-terra px-5 h-10 items-center text-sm font-semibold">Dạo chợ</a>
    </div>
  </div>
</header>

<section class="bg-hero" style="background-image:url('assets/img/about-hero.jpg')">
  <div class="max-w-[1280px] mx-auto px-5 md:px-10 pt-20 pb-14 md:pt-28 md:pb-20 min-h-[74vh] flex flex-col justify-end">
    <div class="grid lg:grid-cols-[1.15fr_.85fr] gap-10 items-end">
      <div class="rise">
        <div class="inline-flex items-center gap-2 border border-white/20 rounded-full px-4 py-2 eyebrow on-image backdrop-blur-sm bg-black/10"><span class="w-1.5 h-1.5 bg-[#e9a978] rounded-full"></span> Từ 2014 — Bát Tràng</div>
        <h1 class="serif text-[42px] md:text-[72px] leading-[.92] mt-6 text-[#f7f2e9]">Chúng mình bắt đầu<br>từ một chiếc <span class="script italic font-normal text-[#e9a978] text-[48px] md:text-[80px]">bát mẻ.</span></h1>
        <p class="text-[15px] leading-7 text-white/70 mt-5 max-w-[54ch]">Năm 2014, tụi mình đặt một lô bát gốm cho quán cà phê nhỏ. Lô đầu mẻ gần nửa. Người thợ bảo: “Gốm nung củi là vậy — lệch một ly là bỏ.” Từ đó tụi mình học cách chọn đồ: ít hơn, kỹ hơn, và chỉ bán thứ mình dám dùng ở nhà mình.</p>
        <div class="flex flex-wrap gap-3 mt-8">
          <a href="shop.php" class="btn-terra px-8 py-4 text-sm font-semibold inline-flex items-center gap-2">Xem bộ sưu tập <i class="fa-solid fa-arrow-right text-xs"></i></a>
          <a href="#lienhe" class="border border-white/30 text-[#f7f2e9] rounded-full px-7 py-4 text-sm hover:bg-[#f7f2e9] hover:text-[#12100d] transition">Liên hệ xưởng</a>
        </div>
      </div>
      <div class="grid grid-cols-3 gap-3 text-center rise rise-2">
        <div class="bg-white/[.07] border border-white/15 backdrop-blur-sm rounded-2xl p-5"><div class="serif text-[30px] font-bold text-[#f7f2e9]">5.000+</div><div class="text-[11px] text-white/60 mt-1">khách giữ lại</div></div>
        <div class="bg-white/[.07] border border-white/15 backdrop-blur-sm rounded-2xl p-5"><div class="serif text-[30px] font-bold text-[#f7f2e9]">12</div><div class="text-[11px] text-white/60 mt-1">xưởng nhỏ</div></div>
        <div class="bg-white/[.07] border border-white/15 backdrop-blur-sm rounded-2xl p-5"><div class="serif text-[30px] font-bold text-[#f7f2e9]">30</div><div class="text-[11px] text-white/60 mt-1">ngày đổi trả</div></div>
      </div>
    </div>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 mt-8 grid md:grid-cols-[1.1fr_.9fr] gap-5 items-stretch">
  <div class="tile min-h-[300px] md:min-h-[420px] p-7 md:p-9" style="background-image:url('assets/img/story.jpg')">
    <div class="eyebrow on-image">Tại xưởng — Bát Tràng</div>
    <div class="serif text-[28px] md:text-[40px] leading-[1] mt-2">Lò nung củi<br>1.280°C.</div>
    <p class="text-sm text-white/70 mt-3 max-w-[36ch]">14 tiếng nung · 2 ngày nguội · mẻ gốm tháng 8.2026 đã bán hết. Ghé xưởng xem nung, tụi mình dẫn đi.</p>
    <span class="text-[11px] font-semibold tracking-[.16em] uppercase mt-5 inline-flex items-center gap-2">Đặt lịch qua email <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
  </div>
  <div class="tile min-h-[300px] md:min-h-[420px] p-7 md:p-9" style="background-image:url('assets/img/packing.jpg')">
    <div class="eyebrow on-image">Gói có tâm</div>
    <div class="serif text-[28px] md:text-[40px] leading-[1] mt-2">Giấy kraft,<br>rơm & dây đay.</div>
    <p class="text-sm text-white/70 mt-3 max-w-[36ch]">Không nilon — mở ra thơm mùi gỗ và rơm. Kèm thiệp viết tay cho từng đơn.</p>
  </div>
</section>

<section class="max-w-[1280px] mx-auto px-4 mt-8 grid md:grid-cols-3 gap-4">
  <div class="card p-6"><div class="w-10 h-10 rounded-full bg-[#fdf1e0] border border-[#eadfd1] grid place-items-center text-[#8a5a2b]"><i class="fa-solid fa-hand-sparkles"></i></div><h3 class="font-semibold mt-4">Chọn kỹ, bán ít</h3><p class="text-sm text-[var(--muted)] leading-6 mt-2">Mỗi tháng chỉ vài chục món. Không chạy theo mẫu mới liên tục — chỉ khi thật sự tốt hơn.</p></div>
  <div class="card p-6"><div class="w-10 h-10 rounded-full bg-[#eef3ea] border border-[#d9e2d1] grid place-items-center text-[#6b7a5c]"><i class="fa-solid fa-leaf"></i></div><h3 class="font-semibold mt-4">Tự nhiên & sửa được</h3><p class="text-sm text-[var(--muted)] leading-6 mt-2">Gốm không chì, gang đúc, gỗ sồi — hỏng quai, nứt men đều có thể sửa.</p></div>
  <div class="card p-6"><div class="w-10 h-10 rounded-full bg-[#f5ece0] border border-[var(--line)] grid place-items-center"><i class="fa-solid fa-box-open"></i></div><h3 class="font-semibold mt-4">Gói có tâm</h3><p class="text-sm text-[var(--muted)] leading-6 mt-2">Giấy kraft, rơm lót, dây đay. Không nilon — mở ra thơm mùi gỗ và rơm.</p></div>
</section>

<section class="max-w-[1280px] mx-auto px-4 mt-8">
  <div class="card p-6 md:p-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <h2 class="serif text-[26px]">Vì sao khách ở lại?</h2>
      <span class="pill px-3 py-1.5 text-xs"><span class="w-2 h-2 bg-[#2e7d32] rounded-full inline-block mr-1"></span> 4.9/5 từ 2.400+ đánh giá</span>
    </div>
    <div class="grid md:grid-cols-3 gap-4 mt-6">
      <div class="bg-[var(--paper)] border border-[var(--line)] rounded-2xl p-5"><div class="text-[#c9a14a] text-xs">★★★★★</div><div class="text-sm leading-6 mt-3">“Bát cầm ấm tay, màu men lên tự nhiên. Mình mua thêm để làm quà tân gia.”</div><div class="text-xs text-[var(--muted)] mt-3">— Chị Lan, Hà Nội</div></div>
      <div class="bg-[var(--paper)] border border-[var(--line)] rounded-2xl p-5"><div class="text-[#c9a14a] text-xs">★★★★★</div><div class="text-sm leading-6 mt-3">“Nồi gang giữ nhiệt rất lâu. Tôi dầu theo hướng dẫn là bóng đẹp.”</div><div class="text-xs text-[var(--muted)] mt-3">— Anh Hùng, TP.HCM</div></div>
      <div class="bg-[var(--paper)] border border-[var(--line)] rounded-2xl p-5"><div class="text-[#c9a14a] text-xs">★★★★★</div><div class="text-sm leading-6 mt-3">“Giao hàng nhanh, gói cẩn thận. Thiệp viết tay dễ thương.”</div><div class="text-xs text-[var(--muted)] mt-3">— Quỳnh, Đà Nẵng</div></div>
    </div>
  </div>
</section>

<section id="lienhe" class="max-w-[1280px] mx-auto px-4 mt-8">
  <div class="bg-hero rounded-[26px]" style="background-image:url('assets/img/cta.jpg')">
    <div class="p-7 md:p-12 flex flex-col md:flex-row gap-8 items-center justify-between">
      <div>
        <div class="eyebrow text-[#e9a978]">Ghé xưởng</div>
        <div class="serif text-[30px] md:text-[40px] leading-none mt-3 text-[#f7f2e9]">Muốn ghé xưởng hay cần tư vấn?</div>
        <div class="text-sm text-[var(--muted)] mt-3 max-w-[52ch]">Nhắn tụi mình — trả lời trong ngày. Hoặc ghé Bát Tràng, tụi mình dẫn đi xem lò.</div>
        <div class="mt-5 flex flex-wrap gap-3 text-sm"><span class="pill px-4 py-2"><i class="fa-regular fa-envelope mr-2"></i>info@chopgiadung.vn</span><span class="pill px-4 py-2"><i class="fa-solid fa-phone mr-2"></i>(028) 3823-8888</span></div>
      </div>
      <div class="flex gap-3 shrink-0"><a href="shop.php" class="btn-terra px-7 py-3.5 text-sm font-semibold">Dạo chợ</a><a href="term.php" class="pill px-6 py-3.5 text-sm font-medium">Điều khoản</a></div>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="max-w-[1280px] mx-auto px-4 py-10">
    <div class="grid md:grid-cols-[1.4fr_.8fr_.8fr_1fr] gap-8 text-sm">
      <div><div class="flex items-center gap-2"><span class="w-8 h-8 rounded-full bg-[#1c1916] text-[#fdf8f1] grid place-items-center text-xs font-bold">cg</span><span class="serif font-bold text-lg">Chợ Gia Dụng</span></div><p class="text-[var(--muted)] leading-6 mt-3">Đồ bếp thủ công, bền và có thể sửa. Gói giấy kraft, giao bằng xe nhỏ.</p></div>
      <div><div class="text-xs tracking-[.14em] uppercase font-semibold text-[var(--muted)]">Khám phá</div><ul class="mt-3 space-y-2"><li><a href="shop.php" class="hover:text-[var(--terracotta)]">Chợ</a></li><li><a href="about.php" class="hover:text-[var(--terracotta)]">Câu chuyện</a></li></ul></div>
      <div><div class="text-xs tracking-[.14em] uppercase font-semibold text-[var(--muted)]">Hỗ trợ</div><ul class="mt-3 space-y-2"><li><a href="term.php" class="hover:text-[var(--terracotta)]">Bảo hành & đổi trả</a></li><li class="text-[var(--muted)]">info@chopgiadung.vn</li></ul></div>
      <div><div class="text-xs tracking-[.14em] uppercase font-semibold text-[var(--muted)]">Kết nối</div><div class="flex gap-2 mt-3"><a href="#" class="w-9 h-9 rounded-full bg-white border border-[var(--line)] grid place-items-center"><i class="fa-brands fa-instagram text-sm"></i></a><a href="#" class="w-9 h-9 rounded-full bg-white border border-[var(--line)] grid place-items-center"><i class="fa-brands fa-facebook text-sm"></i></a></div></div>
    </div>
    <div class="text-center text-xs text-[var(--muted)] mt-8 pt-6 border-t border-[var(--line)]">© 2024 Chợ Gia Dụng · Gốm — Gang — Gỗ — Giấy</div>
  </div>
</footer>
<script src="assets/app.js"></script>
</body>
</html>
