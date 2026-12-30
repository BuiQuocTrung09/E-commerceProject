<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_to_cart'])){
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = max(1,(int)($_POST['qty'] ?? 1));
    if($pid>0){
        $chk = $pdo->prepare("SELECT id FROM products WHERE id=?");
        $chk->execute([$pid]);
        if($chk->fetch()){ $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty; }
    }
    header('Location: index.php?added=1'); exit;
}
$displayName = getDisplayName();
$cartCount = getCartCount();
$added = isset($_GET['added']);
$featured = $pdo->query("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
$catImages = [
    'noi-chao' => 'assets/img/cat-cookware.jpg',
    'bat-dia' => 'assets/img/cat-tableware.jpg',
    'don-dep' => 'assets/img/cat-cleaning.jpg',
    'chieu-sang' => 'assets/img/cat-lighting.jpg',
];
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Chợ Gia Dụng — Bếp ấm, nhà xinh</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,ital,wght@9..144,0,600;9..144,0,700;9..144,1,600&family=Inter:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
:root{--paper:#fdf8f1;--paper2:#f5ece0;--line:#eadfd1;--line2:#e7ddd0;--ink:#1c1916;--muted:#7a6e60;--terracotta:#c45b2f;--terracotta2:#a84522;--sage:#6b7a5c;--cream:#fffaf3;--radius:18px}
*{font-family:'Inter',system-ui,sans-serif}
.serif{font-family:'Fraunces',serif;letter-spacing:-.02em}
.script{font-family:'Instrument Serif',serif}
body{background:var(--paper);color:var(--ink)}
.topbar{background:var(--ink);color:#f5ece0}
.header{background:rgba(253,248,241,.88);backdrop-filter:blur(12px);border-bottom:1px solid var(--line)}
.nav-link{position:relative;font-size:13px;letter-spacing:.02em;color:#3a332d;text-underline-offset:6px}
.nav-link:hover{color:var(--ink)}
.nav-link.active{font-weight:600;color:var(--ink);text-decoration:underline;text-decoration-thickness:1.5px}
.pill{border:1px solid var(--line);background:var(--cream);border-radius:999px}
.btn-terra{background:var(--terracotta);color:white;border-radius:999px;transition:all .2s}
.btn-terra:hover{background:var(--terracotta2);transform:translateY(-1px);box-shadow:0 8px 20px rgba(196,91,47,.25)}
.btn-ghost{border:1px solid var(--line);background:white;border-radius:999px}
.product-card{background:white;border:1px solid var(--line);border-radius:22px;overflow:hidden;transition:all .25s}
.product-card:hover{transform:translateY(-3px);box-shadow:0 18px 40px rgba(28,25,22,.08);border-color:#ddd0beb0}
.img-wrap{background:var(--paper2);position:relative}
.badge-sale{position:absolute;top:12px;left:12px;background:var(--ink);color:#fff;font-size:11px;letter-spacing:.06em;padding:5px 9px;border-radius:999px;font-weight:600}
.price-new{font-family:'Fraunces',serif;font-weight:700;font-size:19px;color:var(--ink)}
.price-old{font-size:12px;color:#9a8e81;text-decoration:line-through}
.star{color:#c9a14a;font-size:11px}
.underline-deco{background:linear-gradient(to right, var(--terracotta) 0, var(--terracotta) 100%);background-size:100% 8px;background-repeat:no-repeat;background-position:0 92%;padding-bottom:2px}
.mobile-menu{max-height:0;overflow:hidden;transition:max-height .28s ease;border-top:1px solid transparent}
.mobile-menu.active{max-height:520px;border-top-color:var(--line)}
</style>
<link rel="stylesheet" href="assets/theme.css">
<link rel="preload" as="image" href="assets/img/hero.jpg" fetchpriority="high">
</head>
<body class="antialiased">
<div class="topbar text-[11px] tracking-[.14em] uppercase">
  <div class="max-w-[1280px] mx-auto px-4 py-[10px] flex items-center justify-between gap-4">
    <div class="hidden lg:flex items-center gap-6"><span><i class="fa-regular fa-envelope mr-2 opacity-60"></i>info@chopgiadung.vn</span><span class="opacity-30">•</span><span><i class="fa-solid fa-phone mr-2 opacity-60"></i>(028) 3823 — 8888</span></div>
    <div class="flex-1 lg:flex-none text-center">Miễn phí vận chuyển đơn từ 500.000đ — Đổi trả 30 ngày</div>
    <div class="hidden lg:flex items-center gap-3"><a href="about.php" class="hover:text-white/70">Về chúng tôi</a><span class="opacity-30">•</span><a href="term.php" class="hover:text-white/70">Điều khoản</a></div>
  </div>
</div>

<header class="header sticky top-0 z-40">
  <div class="max-w-[1280px] mx-auto px-4">
    <div class="flex items-center gap-3 lg:gap-6 py-4">
      <a href="index.php" class="flex items-center gap-3 shrink-0">
        <span class="w-10 h-10 rounded-full bg-[#1c1916] text-[#fdf8f1] grid place-items-center text-[15px] font-bold tracking-tight">cg</span>
        <span class="leading-none"><span class="serif text-[20px] font-bold tracking-tight block">Chợ Gia Dụng</span><span class="text-[11px] tracking-[.18em] uppercase text-[#7a6e60] block -mt-1">Est. 2014 — Saigon</span></span>
      </a>

      <nav class="hidden lg:flex items-center gap-5 xl:gap-7 ml-4 xl:ml-8">
        <a href="index.php" class="nav-link active">Trang chủ</a>
        <a href="shop.php" class="nav-link">Bộ sưu tập</a>
        <div class="relative group">
          <button class="nav-link flex items-center gap-1.5">Danh mục <i class="fa-solid fa-chevron-down text-[10px] opacity-60"></i></button>
          <div class="hidden group-hover:grid absolute left-1/2 -translate-x-1/2 top-[22px] bg-white border border-[var(--line)] rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,.12)] p-6 grid-cols-2 gap-6 w-[520px]">
            <div><div class="text-[11px] tracking-[.14em] uppercase text-[var(--muted)] mb-3">Nấu nướng</div><ul class="space-y-2 text-sm"><li><a href="shop.php?cat=noi-chao" class="hover:text-[var(--terracotta)]">Nồi & chảo gang</a></li><li><a href="shop.php?cat=noi-chao" class="hover:text-[var(--terracotta)]">Bếp & phụ kiện</a></li><li><a href="shop.php?cat=noi-chao" class="hover:text-[var(--terracotta)]">Dao & thớt gỗ</a></li></ul></div>
            <div><div class="text-[11px] tracking-[.14em] uppercase text-[var(--muted)] mb-3">Sống chậm</div><ul class="space-y-2 text-sm"><li><a href="shop.php?cat=bat-dia" class="hover:text-[var(--terracotta)]">Bát đĩa gốm</a></li><li><a href="shop.php?cat=don-dep" class="hover:text-[var(--terracotta)]">Dọn dẹp & lưu trữ</a></li><li><a href="shop.php?cat=chieu-sang" class="hover:text-[var(--terracotta)]">Ánh sáng ấm</a></li></ul></div>
            <div class="col-span-2 mt-2 bg-[var(--paper2)] rounded-xl p-4 flex items-center justify-between"><span class="text-sm"><span class="font-semibold">Bộ sưu tập Thu 2026</span> — gốm men tro, gỗ sồi tự nhiên</span><a href="shop.php" class="text-sm font-semibold underline">Xem ngay →</a></div>
          </div>
        </div>
        <a href="about.php" class="nav-link">Câu chuyện</a>
      </nav>

      <div class="hidden xl:flex items-center flex-1 max-w-[320px] ml-auto">
        <div class="pill flex items-center w-full px-1 h-[42px] gap-1">
          <i class="fa-solid fa-magnifying-glass text-[#9a8e81] ml-3 text-sm"></i>
          <input id="searchInput" placeholder="Tìm nồi gang, bát gốm..." class="flex-1 bg-transparent outline-none text-[13px] placeholder:text-[#9a8e81] px-2">
          <button id="headerSearchBtn" class="btn-terra px-5 h-[34px] text-[13px] font-semibold shrink-0">Tìm</button>
        </div>
      </div>

      <div class="flex items-center gap-2 ml-auto md:ml-4">
        <div class="hidden md:flex items-center gap-3 pl-2">
          <div class="relative group">
            <button class="pill h-[42px] px-4 flex items-center gap-2.5 text-sm">
              <span class="w-7 h-7 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center text-xs"><i class="fa-regular fa-user"></i></span>
              <span class="max-w-[110px] truncate text-left leading-none"><span class="block text-[11px] tracking-wide uppercase text-[var(--muted)]">Xin chào</span><span class="block font-medium -mt-0.5"><?php echo $displayName; ?></span></span>
              <i class="fa-solid fa-chevron-down text-[10px] opacity-40"></i>
            </button>
            <div class="hidden group-hover:block absolute right-0 top-[46px] bg-white border border-[var(--line)] rounded-2xl shadow-xl w-56 overflow-hidden">
              <?php if(isLoggedIn()): ?>
                <div class="px-4 py-3 bg-[var(--paper)] border-b border-[var(--line)]"><div class="text-sm font-semibold truncate"><?php echo $displayName; ?></div><div class="text-xs text-[var(--muted)] truncate"><?php echo htmlspecialchars($_SESSION['email']??''); ?></div></div>
                <a href="profile.php" class="flex items-center gap-2.5 px-4 py-3 text-sm hover:bg-[var(--paper)]"><i class="fa-regular fa-user text-xs opacity-50"></i>Tài khoản của tôi</a>
                <?php if(isAdmin()): ?><a href="admin.php" class="flex items-center gap-2.5 px-4 py-3 text-sm font-medium hover:bg-[var(--paper)]"><i class="fa-solid fa-shield-halved text-xs"></i>Trang quản trị</a><?php endif; ?>
                <a href="cart.php" class="flex items-center justify-between px-4 py-3 text-sm hover:bg-[var(--paper)]">Giỏ hàng <span class="bg-[var(--ink)] text-white text-xs px-2 py-0.5 rounded-full"><?php echo $cartCount; ?></span></a>
                <a href="logout.php" class="block px-4 py-3 text-sm text-[var(--terracotta)] hover:bg-[var(--paper)] border-t border-[var(--line)]">Đăng xuất</a>
              <?php else: ?>
                <a href="login.php" class="block px-4 py-3 text-sm hover:bg-[var(--paper)]">Đăng nhập</a>
                <a href="register.php" class="block px-4 py-3 text-sm hover:bg-[var(--paper)]">Tạo tài khoản</a>
                <div class="px-4 py-3 text-xs text-[var(--muted)] border-t border-[var(--line)]">Thành viên mới giảm 10% đơn đầu.</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <a href="cart.php" class="relative pill h-[42px] px-3 sm:px-4 flex items-center gap-2 text-sm font-medium hover:border-[#d8cabd] transition">
          <i class="fa-solid fa-bag-shopping text-[#3a332d]"></i><span class="hidden sm:inline">Giỏ</span>
          <span class="bg-[var(--terracotta)] text-white text-[11px] font-bold min-w-[20px] h-5 grid place-items-center rounded-full px-1.5"><?php echo $cartCount; ?></span>
        </a>
        <button class="lg:hidden pill w-[40px] h-[40px] sm:w-[42px] sm:h-[42px] grid place-items-center" id="hamburger" aria-label="menu"><i class="fa-solid fa-bars"></i></button>
      </div>
    </div>

    <div id="mobileMenu" class="mobile-menu lg:hidden">
      <div class="py-3 space-y-1">
        <div class="flex gap-2 px-1 pb-3">
          <div class="pill flex-1 flex items-center px-3 h-10 gap-2"><i class="fa-solid fa-magnifying-glass text-sm opacity-50"></i><input id="mSearch" placeholder="Tìm sản phẩm..." class="flex-1 bg-transparent outline-none text-sm"></div>
          <button onclick="const v=document.getElementById('mSearch').value.trim(); if(v) location.href='shop.php?search='+encodeURIComponent(v)" class="btn-terra px-5 h-10 text-sm font-semibold">Tìm</button>
        </div>
        <a href="index.php" class="block px-3 py-3 text-sm font-semibold bg-white border border-[var(--line)] rounded-xl">Trang chủ</a>
        <a href="shop.php" class="block px-3 py-3 text-sm bg-white border border-[var(--line)] rounded-xl">Bộ sưu tập — tất cả sản phẩm</a>
        <div class="grid grid-cols-2 gap-2">
          <a href="shop.php?cat=noi-chao" class="bg-white border border-[var(--line)] rounded-xl px-3 py-3 text-sm">Nồi & Chảo</a>
          <a href="shop.php?cat=bat-dia" class="bg-white border border-[var(--line)] rounded-xl px-3 py-3 text-sm">Bát đĩa gốm</a>
          <a href="shop.php?cat=don-dep" class="bg-white border border-[var(--line)] rounded-xl px-3 py-3 text-sm">Dọn dẹp</a>
          <a href="shop.php?cat=chieu-sang" class="bg-white border border-[var(--line)] rounded-xl px-3 py-3 text-sm">Ánh sáng</a>
        </div>
        <div class="flex gap-2 pt-2"><?php if(isLoggedIn()): ?><a href="profile.php" class="flex-1 text-center btn-ghost py-3 text-sm">Tài khoản</a><?php if(isAdmin()): ?><a href="admin.php" class="flex-1 text-center btn-ghost py-3 text-sm">Quản trị</a><?php endif; ?><a href="logout.php" class="flex-1 text-center btn-ghost py-3 text-sm">Đăng xuất</a><?php else: ?><a href="login.php" class="flex-1 text-center btn-ghost py-3 text-sm">Đăng nhập</a><a href="register.php" class="flex-1 text-center btn-terra py-3 text-sm">Đăng ký</a><?php endif; ?></div>
      </div>
    </div>
  </div>
</header>

<?php if($added): ?>
<div class="max-w-[1280px] mx-auto px-4 mt-4"><div class="bg-[#f1eadf] border border-[var(--line)] rounded-2xl px-4 py-3 flex items-center justify-between text-sm"><span><span class="inline-flex w-6 h-6 rounded-full bg-[#1c1916] text-white place-items-center justify-center text-xs mr-2">✓</span>Đã thêm vào giỏ — cảm ơn bạn đã chọn đồ thủ công.</span><a href="cart.php" class="font-semibold underline underline-offset-4">Mở giỏ hàng →</a></div></div>
<?php endif; ?>

<!-- HERO — full-bleed editorial image -->
<section class="bg-hero" style="background-image:url('assets/img/hero.jpg')">
  <div class="max-w-[1280px] mx-auto px-5 md:px-10 min-h-[78vh] md:min-h-[86vh] flex flex-col justify-end pt-24 pb-12 md:pb-16">
    <div class="grid lg:grid-cols-[1.15fr_.85fr] gap-10 items-end">
      <div class="rise">
        <div class="inline-flex items-center gap-2.5 border border-white/20 rounded-full px-4 py-2 eyebrow on-image backdrop-blur-sm bg-black/10"><span class="w-1.5 h-1.5 bg-[#e9a978] rounded-full animate-pulse"></span> Bộ sưu tập Thu 2026 — Số lượng giới hạn</div>
        <h1 class="serif text-[46px] sm:text-[64px] md:text-[84px] leading-[.9] mt-6 text-[#f7f2e9]">
          Bếp là nơi<br>
          <span class="script font-normal italic text-[#e9a978] text-[52px] sm:text-[72px] md:text-[92px]">giữ lửa</span> cho<br>
          cả ngôi nhà.
        </h1>
        <p class="text-[15px] leading-7 text-white/75 mt-6 max-w-[44ch]">Đồ gốm nung củi, nồi gang đúc thủ công và đèn giấy — tuyển chọn từ những xưởng nhỏ Việt Nam. Bền, ấm, và càng dùng càng đẹp.</p>
        <div class="flex flex-wrap gap-3 mt-8">
          <a href="shop.php" class="btn-terra px-8 py-4 text-sm font-semibold inline-flex items-center gap-2">Khám phá bộ sưu tập <i class="fa-solid fa-arrow-right text-xs"></i></a>
          <a href="about.php" class="border border-white/30 text-[#f7f2e9] rounded-full px-7 py-4 text-sm font-medium hover:bg-[#f7f2e9] hover:text-[#12100d] transition">Câu chuyện xưởng gốm</a>
        </div>
      </div>

      <div class="hidden md:flex justify-end rise rise-2">
        <div class="w-[240px] bg-[#f7f2e9]/10 border border-white/15 backdrop-blur-md rounded-2xl p-3 text-[#f7f2e9]">
          <div class="h-[250px] rounded-xl overflow-hidden"><img src="assets/img/teapot.jpg" alt="Ấm trà gốm men tro" class="w-full h-full object-cover"></div>
          <div class="flex items-center justify-between mt-3 px-1">
            <div><div class="eyebrow on-image">Lookbook 01</div><div class="serif text-[17px] mt-1">Ấm trà men tro</div></div>
            <a href="shop.php?cat=bat-dia" class="w-9 h-9 rounded-full border border-white/25 grid place-items-center hover:bg-[#f7f2e9] hover:text-[#12100d] transition"><i class="fa-solid fa-arrow-right text-xs"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-wrap items-center gap-x-8 gap-y-3 mt-10 pt-6 border-t border-white/15 text-xs text-white/70 rise rise-3">
      <span class="inline-flex items-center gap-2"><i class="fa-solid fa-star text-[#e9a978]"></i> <b class="text-white font-semibold">4.9/5</b> từ 2.400+ đánh giá</span>
      <span class="inline-flex items-center gap-2"><i class="fa-solid fa-truck-fast text-[#e9a978]"></i> Giao 1–3 ngày toàn quốc</span>
      <span class="inline-flex items-center gap-2"><i class="fa-solid fa-hand-sparkles text-[#e9a978]"></i> Làm tay tại Bát Tràng</span>
      <span class="hidden lg:inline-flex items-center gap-2 ml-auto tracking-[.24em] uppercase text-[10px] text-white/50">Gốm — Gang — Gỗ — Giấy</span>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee" aria-hidden="true"><div class="marquee-track">
  <span>Gốm nung củi</span><span>·</span><span>Gang đúc thủ công</span><span>·</span><span>Gói giấy kraft</span><span>·</span><span>Đổi trả 30 ngày</span><span>·</span><span>Bảo hành 12 tháng</span><span>·</span>
  <span>Gốm nung củi</span><span>·</span><span>Gang đúc thủ công</span><span>·</span><span>Gói giấy kraft</span><span>·</span><span>Đổi trả 30 ngày</span><span>·</span><span>Bảo hành 12 tháng</span><span>·</span>
</div></div>

<!-- TRUST BAR -->
<section class="max-w-[1280px] mx-auto px-4 mt-10">
  <div class="grid md:grid-cols-3 gap-4">
    <div class="card p-6 flex items-center gap-4"><span class="w-11 h-11 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center text-sm shrink-0"><i class="fa-solid fa-truck-fast"></i></span><div><div class="font-semibold text-sm">Giao 1–3 ngày</div><div class="text-xs text-[var(--muted)] mt-0.5">Freeship cho đơn từ 500.000đ</div></div></div>
    <div class="card p-6 flex items-center gap-4"><span class="w-11 h-11 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center text-sm shrink-0"><i class="fa-solid fa-rotate-left"></i></span><div><div class="font-semibold text-sm">Đổi trả 30 ngày</div><div class="text-xs text-[var(--muted)] mt-0.5">Không cần lý do, không mất phí</div></div></div>
    <div class="card p-6 flex items-center gap-4"><span class="w-11 h-11 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center text-sm shrink-0"><i class="fa-solid fa-certificate"></i></span><div><div class="font-semibold text-sm">Bảo hành 12 tháng</div><div class="text-xs text-[var(--muted)] mt-0.5">Sửa miễn phí trọn đời sản phẩm</div></div></div>
  </div>
</section>

<!-- CATEGORIES — image tiles -->
<section class="max-w-[1280px] mx-auto px-4 mt-16">
  <div class="flex items-end justify-between gap-4">
    <div>
      <div class="eyebrow text-[var(--muted)]">Chọn theo không gian</div>
      <h2 class="serif text-[34px] md:text-[48px] leading-[.98] mt-3">Mỗi góc bếp,<br>một <span class="italic font-normal">câu chuyện.</span></h2>
    </div>
    <a href="shop.php" class="hidden md:inline-flex items-center gap-2 text-sm font-medium uppercase tracking-[.14em] hover:gap-3 transition-all">Tất cả danh mục <i class="fa-solid fa-arrow-right text-xs"></i></a>
  </div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
    <a href="shop.php?cat=noi-chao" class="tile min-h-[340px] md:min-h-[430px] p-6" style="background-image:url('assets/img/cat-cookware.jpg')">
      <span class="tile-icon mb-auto"><i class="fa-solid fa-fire-burner"></i></span>
      <div class="eyebrow on-image">01 — Nấu nướng</div>
      <div class="serif text-[24px] leading-tight mt-1">Nồi & Chảo gang</div>
      <div class="text-xs text-white/70 mt-1.5 leading-5">Giữ nhiệt sâu, càng tôi càng bóng</div>
      <div class="text-[11px] font-semibold tracking-[.14em] uppercase mt-4 inline-flex items-center gap-2">Xem 48 món <i class="fa-solid fa-arrow-right text-[10px]"></i></div>
    </a>
    <a href="shop.php?cat=bat-dia" class="tile min-h-[340px] md:min-h-[430px] p-6 lg:mt-8" style="background-image:url('assets/img/cat-tableware.jpg')">
      <span class="tile-icon mb-auto"><i class="fa-solid fa-bowl-rice"></i></span>
      <div class="eyebrow on-image">02 — Bàn ăn</div>
      <div class="serif text-[24px] leading-tight mt-1">Bát đĩa gốm</div>
      <div class="text-xs text-white/70 mt-1.5 leading-5">Men tro, men lam — nung củi</div>
      <div class="text-[11px] font-semibold tracking-[.14em] uppercase mt-4 inline-flex items-center gap-2">Xem 32 món <i class="fa-solid fa-arrow-right text-[10px]"></i></div>
    </a>
    <a href="shop.php?cat=don-dep" class="tile min-h-[340px] md:min-h-[430px] p-6" style="background-image:url('assets/img/cat-cleaning.jpg')">
      <span class="tile-icon mb-auto"><i class="fa-solid fa-broom"></i></span>
      <div class="eyebrow on-image">03 — Sống chậm</div>
      <div class="serif text-[24px] leading-tight mt-1">Dọn dẹp & lưu trữ</div>
      <div class="text-xs text-white/70 mt-1.5 leading-5">Mây tre, gỗ, vải lanh</div>
      <div class="text-[11px] font-semibold tracking-[.14em] uppercase mt-4 inline-flex items-center gap-2">Xem 26 món <i class="fa-solid fa-arrow-right text-[10px]"></i></div>
    </a>
    <a href="shop.php?cat=chieu-sang" class="tile min-h-[340px] md:min-h-[430px] p-6 lg:mt-8" style="background-image:url('assets/img/cat-lighting.jpg')">
      <span class="tile-icon mb-auto"><i class="fa-regular fa-lightbulb"></i></span>
      <div class="eyebrow on-image">04 — Ánh sáng</div>
      <div class="serif text-[24px] leading-tight mt-1">Ánh sáng ấm</div>
      <div class="text-xs text-white/70 mt-1.5 leading-5">Đèn giấy, đèn mây cho buổi tối</div>
      <div class="text-[11px] font-semibold tracking-[.14em] uppercase mt-4 inline-flex items-center gap-2">Xem 19 món <i class="fa-solid fa-arrow-right text-[10px]"></i></div>
    </a>
  </div>
</section>

<!-- FEATURED -->
<section class="max-w-[1280px] mx-auto px-4 mt-20">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div>
      <div class="eyebrow text-[var(--muted)]">Tuyển chọn của tụi mình</div>
      <h2 class="serif text-[34px] md:text-[48px] leading-none mt-3">Được yêu thích <span class="underline-deco">nhất tháng</span></h2>
      <p class="text-sm text-[var(--muted)] mt-3 max-w-[60ch]">Không chạy theo trend — chỉ chọn đồ dùng được lâu, sửa được, và đẹp dần theo năm tháng.</p>
    </div>
    <a href="shop.php" class="btn-ghost px-6 py-3 text-xs uppercase tracking-[.14em] font-medium hidden md:inline-flex items-center gap-2">Xem bộ sưu tập <i class="fa-solid fa-arrow-right text-xs"></i></a>
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mt-8">
    <?php foreach($featured as $p):
      $discount=0; if(!empty($p['old_price']) && $p['old_price']>$p['price']) $discount=round((1-$p['price']/$p['old_price'])*100);
      $pimg = !empty($p['image']) ? $p['image'] : 'assets/img/product-placeholder.jpg';
    ?>
    <div class="product-card flex flex-col">
      <a href="product-details.php?id=<?php echo $p['id']; ?>" class="img-wrap h-[220px] md:h-[280px] grid place-items-center overflow-hidden block">
        <?php if($discount>0): ?><span class="badge-sale">-<?php echo $discount; ?>%</span><?php endif; ?>
        <img src="<?php echo htmlspecialchars($pimg); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
        <span class="absolute bottom-3 left-3 bg-white/90 backdrop-blur border border-[var(--line)] text-[10px] tracking-[.12em] uppercase px-3 py-1.5 rounded-full"><?php echo htmlspecialchars($p['cat_name']??'Thủ công'); ?></span>
      </a>
      <div class="p-4 md:p-5 flex flex-col flex-1">
        <div class="eyebrow text-[var(--muted)]">Chợ Gia Dụng</div>
        <a href="product-details.php?id=<?php echo $p['id']; ?>" class="serif text-[17px] leading-tight line-clamp-2 hover:text-[var(--terracotta)] transition mt-1.5"><?php echo htmlspecialchars($p['name']); ?></a>
        <div class="text-xs text-[var(--muted)] mt-1.5 line-clamp-2"><?php echo htmlspecialchars(mb_strimwidth($p['description']??'',0,70,'…')); ?></div>
        <div class="flex items-center gap-1 mt-3">
          <?php for($i=1;$i<=5;$i++): ?><i class="fa-solid fa-star star <?php echo $i<=round($p['rating'])?'':'opacity-20'; ?>"></i><?php endfor; ?>
          <span class="text-xs text-[var(--muted)] ml-1"><?php echo number_format((float)$p['rating'],1); ?> · <?php echo (int)$p['review_count']; ?> đánh giá</span>
        </div>
        <div class="flex items-end justify-between gap-2 mt-4 pt-4 border-t border-[var(--line)]">
          <div><div class="price-new"><?php echo formatPrice($p['price']); ?></div><?php if($discount>0): ?><div class="price-old"><?php echo formatPrice($p['old_price']); ?></div><?php endif; ?></div>
          <form method="post"><input type="hidden" name="product_id" value="<?php echo $p['id']; ?>"><input type="hidden" name="qty" value="1"><button name="add_to_cart" class="w-10 h-10 rounded-full bg-[var(--ink)] text-white grid place-items-center hover:bg-[var(--terracotta)] transition" aria-label="Thêm vào giỏ"><i class="fa-solid fa-plus text-xs"></i></button></form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="text-center mt-8 md:hidden"><a href="shop.php" class="btn-ghost inline-flex px-7 py-3.5 text-sm font-medium">Xem tất cả ở chợ</a></div>
</section>

<!-- STORY — image background band -->
<section class="bg-hero mt-20" style="background-image:url('assets/img/story.jpg')">
  <div class="max-w-[1280px] mx-auto px-5 md:px-10 py-16 md:py-24 grid lg:grid-cols-[1.05fr_.95fr] gap-10 items-center">
    <div>
      <div class="eyebrow text-[#e9a978]">Từ xưởng gốm Bát Tràng</div>
      <h3 class="serif text-[34px] md:text-[52px] leading-[.98] mt-4 text-[#f7f2e9]">Chúng mình không bán “đồ gia dụng”.<br>Chúng mình bán <span class="italic font-normal">đồ để dùng cả đời.</span></h3>
      <p class="text-[15px] text-white/70 leading-7 mt-5 max-w-[54ch]">Mỗi chiếc bát được vuốt tay, phơi ba nắng, rồi nung 14 tiếng. Lệch một ly là bỏ. Vì thế lô hàng mỗi tháng chỉ vài chục chiếc — nhưng cầm lên bạn sẽ hiểu vì sao người ta giữ nó mười năm.</p>
      <div class="flex flex-wrap gap-x-8 gap-y-3 mt-7 text-sm text-white/80">
        <span class="inline-flex items-center gap-2"><i class="fa-solid fa-arrows-rotate text-[#e9a978] text-xs"></i> Sửa & thay nắp trọn đời</span>
        <span class="inline-flex items-center gap-2"><i class="fa-solid fa-pen-nib text-[#e9a978] text-xs"></i> Khắc tên theo yêu cầu</span>
      </div>
      <a href="about.php" class="btn-terra inline-flex items-center gap-2 mt-8 px-7 py-3.5 text-sm font-semibold">Đọc câu chuyện xưởng <i class="fa-solid fa-arrow-right text-xs"></i></a>
    </div>
    <div class="grid grid-cols-3 gap-4 text-center">
      <div class="bg-white/[.07] border border-white/15 rounded-2xl p-5 backdrop-blur-sm"><div class="serif text-[30px] font-bold text-[#f7f2e9]">1.280°C</div><div class="text-[11px] text-white/60 mt-1.5 leading-4">Nung củi 14 tiếng</div></div>
      <div class="bg-white/[.07] border border-white/15 rounded-2xl p-5 backdrop-blur-sm"><div class="serif text-[30px] font-bold text-[#f7f2e9]">12</div><div class="text-[11px] text-white/60 mt-1.5 leading-4">xưởng thủ công</div></div>
      <div class="bg-white/[.07] border border-white/15 rounded-2xl p-5 backdrop-blur-sm"><div class="serif text-[30px] font-bold text-[#f7f2e9]">2.400+</div><div class="text-[11px] text-white/60 mt-1.5 leading-4">đánh giá 5 sao</div></div>
    </div>
  </div>
</section>

<!-- LOOKBOOK / CTA -->
<section class="max-w-[1280px] mx-auto px-4 mt-20">
  <div class="grid md:grid-cols-2 gap-5">
    <a href="shop.php?cat=bat-dia" class="tile min-h-[320px] md:min-h-[440px] p-7 md:p-9" style="background-image:url('assets/img/packing.jpg')">
      <div class="eyebrow on-image">Gói có tâm</div>
      <div class="serif text-[30px] md:text-[40px] leading-[1] mt-2">Mở hộp ra<br>thơm mùi gỗ & rơm.</div>
      <p class="text-sm text-white/70 mt-3 max-w-[34ch]">Giấy kraft, rơm lót, dây đay — không một miếng nilon. Kèm thiệp viết tay nếu bạn ghi chú.</p>
      <span class="text-[11px] font-semibold tracking-[.16em] uppercase mt-5 inline-flex items-center gap-2">Xem bí quyết gói <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
    </a>
    <a href="shop.php?cat=chieu-sang" class="tile min-h-[320px] md:min-h-[440px] p-7 md:p-9" style="background-image:url('assets/img/cta.jpg')">
      <div class="eyebrow on-image">Bàn ăn tối nay</div>
      <div class="serif text-[30px] md:text-[40px] leading-[1] mt-2">Ánh nến, gốm mộc<br>và một bữa thật chậm.</div>
      <p class="text-sm text-white/70 mt-3 max-w-[34ch]">Bộ sưu tập ánh sáng ấm — đèn giấy, đèn mây, nến gốm cho những buổi tối se lạnh.</p>
      <span class="text-[11px] font-semibold tracking-[.16em] uppercase mt-5 inline-flex items-center gap-2">Khám phá ánh sáng <i class="fa-solid fa-arrow-right text-[10px]"></i></span>
    </a>
  </div>
</section>

<!-- NEWSLETTER -->
<section id="contact" class="max-w-[1280px] mx-auto px-4 mt-16">
  <div class="bg-hero rounded-[26px]" style="background-image:url('assets/img/teapot.jpg')">
    <div class="p-8 md:p-14 flex flex-col md:flex-row gap-8 items-center justify-between">
      <div>
        <div class="eyebrow text-[#e9a978]">Thư nhà</div>
        <div class="serif text-[30px] md:text-[40px] leading-none mt-3 text-[#f7f2e9]">Mỗi tháng một lá thư.</div>
        <div class="text-sm text-white/65 mt-3 max-w-[48ch]">Công thức bếp, cách tôi nồi gang, và mã giảm 10% cho lần đầu. Không spam.</div>
      </div>
      <form onsubmit="event.preventDefault(); this.querySelector('button').textContent='Đã gửi ✓'; setTimeout(()=>alert('Cảm ơn bạn!'),200)" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
        <input type="email" required placeholder="Email của bạn" class="flex-1 min-w-0 w-full md:w-[280px] h-[50px] rounded-full px-5 bg-white/95 text-[#12100d] outline-none text-sm placeholder:text-[#9a8e81]">
        <button class="btn-terra px-8 h-[50px] w-full sm:w-auto text-sm font-semibold shrink-0">Gửi</button>
      </form>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="max-w-[1280px] mx-auto px-4 py-14">
    <div class="grid md:grid-cols-[1.4fr_.8fr_.8fr_1fr] gap-10">
      <div>
        <div class="flex items-center gap-2"><span class="w-9 h-9 rounded-full bg-[#1c1916] text-[#fdf8f1] grid place-items-center text-xs font-bold">cg</span><span class="serif font-bold text-xl">Chợ Gia Dụng</span></div>
        <p class="text-sm text-[var(--muted)] leading-6 mt-4 max-w-[38ch]">Đồ bếp thủ công, bền và có thể sửa. Chúng mình gói bằng giấy kraft, giao bằng xe nhỏ, và luôn trả lời tin nhắn trong ngày.</p>
        <div class="text-xs text-[var(--muted)] mt-5">© 2026 Chợ Gia Dụng · Gốm — Gang — Gỗ — Giấy</div>
      </div>
      <div><div class="eyebrow text-[var(--muted)]">Khám phá</div><ul class="mt-4 space-y-2.5 text-sm"><li><a href="shop.php">Bộ sưu tập</a></li><li><a href="shop.php?cat=bat-dia">Bát đĩa gốm</a></li><li><a href="about.php">Câu chuyện</a></li></ul></div>
      <div><div class="eyebrow text-[var(--muted)]">Hỗ trợ</div><ul class="mt-4 space-y-2.5 text-sm"><li class="text-[var(--muted)]">Hotline (028) 3823-8888</li><li class="text-[var(--muted)]">info@chopgiadung.vn</li><li><a href="term.php">Bảo hành & đổi trả</a></li></ul></div>
      <div><div class="eyebrow text-[var(--muted)]">Ở lại cùng nhau</div><div class="flex gap-2 mt-4"><a href="#" class="w-10 h-10 rounded-full bg-white border border-[var(--line)] grid place-items-center"><i class="fa-brands fa-instagram text-sm"></i></a><a href="#" class="w-10 h-10 rounded-full bg-white border border-[var(--line)] grid place-items-center"><i class="fa-brands fa-facebook text-sm"></i></a><a href="#" class="w-10 h-10 rounded-full bg-white border border-[var(--line)] grid place-items-center"><i class="fa-brands fa-youtube text-sm"></i></a></div><div class="pill inline-flex items-center gap-2 mt-5 px-3.5 py-2 text-xs"><span class="w-2 h-2 bg-[#7ec28a] rounded-full"></span> Xưởng mở T2–T7, 9h–18h</div></div>
    </div>
  </div>
</footer>

<script src="assets/app.js"></script>
<script>
setTimeout(()=>{ const t=document.querySelector('.bg-\\[\\#f1eadf\\]'); if(t&&t.textContent.includes('Đã thêm')) t.parentElement.style.display='none'; },3200);
</script>
</body>
</html>
