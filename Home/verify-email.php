<?php
require_once 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(isLoggedIn()){ header('Location: index.php'); exit; }

/*
 * Xác minh email sau khi tạo tài khoản — 2 bước:
 *   Bước 1: nhập email → gửi mã OTP 6 số (hiệu lực 10 phút, tối đa 3 lần gửi / 15 phút)
 *   Bước 2: nhập mã → kích hoạt tài khoản (email_verified_at) và tự đăng nhập
 * Trạng thái email đang xác minh lưu trong $_SESSION['verify_email'].
 */

$error=''; $success='';
$notice = $_SESSION['verify_notice'] ?? '';
unset($_SESSION['verify_notice']);
$step = empty($_SESSION['verify_email']) ? 1 : 2;

if(isset($_GET['change'])){
    unset($_SESSION['verify_email']);
    header('Location: verify-email.php'); exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    csrfCheck();
    $action = $_POST['action'] ?? '';

    /* ---------- Gửi mã (lần đầu hoặc gửi lại) ---------- */
    if($action==='send_code' || $action==='resend_code'){
        $email = $action==='resend_code' ? ($_SESSION['verify_email'] ?? '') : trim($_POST['email'] ?? '');
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = 'Email chưa đúng định dạng.';
            $step = 1;
        } else {
            $st = $pdo->prepare("SELECT id, first_name, last_name, email, email_verified_at FROM users WHERE email=?");
            $st->execute([$email]);
            $user = $st->fetch(PDO::FETCH_ASSOC);
            if(!$user){
                $error = 'Email này chưa có tài khoản. Bạn tạo tài khoản trước nhé.';
                unset($_SESSION['verify_email']);
                $step = 1;
            } elseif(!empty($user['email_verified_at'])){
                $success = 'Email này đã được xác minh. Bạn đăng nhập được rồi.';
                unset($_SESSION['verify_email']);
                $step = 1;
            } else {
                $res = issueEmailVerifyOtp($pdo, $user);
                $_SESSION['verify_email'] = $email;
                $step = 2;
                if($res==='ok'){
                    $success = 'Mã OTP 6 số đã gửi tới <b>'.maskEmail($email).'</b> — kiểm tra cả hộp Spam nhé (hiệu lực 10 phút).';
                } elseif($res==='limit'){
                    $error = 'Bạn đã yêu cầu quá nhiều mã trong 15 phút. Thử lại sau ít phút nhé.';
                } else {
                    $error = 'Chưa gửi được email lúc này. Thử lại sau ít phút. (Máy cá nhân: xem mã trong Home/otp_dev.log)';
                }
            }
        }
    }

    /* ---------- Nhập mã OTP để kích hoạt ---------- */
    if($action==='verify_code'){
        $email = $_SESSION['verify_email'] ?? '';
        $otp   = preg_replace('/\D/', '', $_POST['otp'] ?? '');
        if($email===''){
            $error = 'Phiên đã hết. Hãy nhập lại email.';
            $step = 1;
        } elseif(strlen($otp)!==6){
            $error = 'Mã OTP gồm 6 chữ số.';
            $step = 2;
        } else {
            $st = $pdo->prepare("SELECT id, first_name, last_name, email, role, email_verified_at FROM users WHERE email=?");
            $st->execute([$email]);
            $user = $st->fetch(PDO::FETCH_ASSOC);
            if(!$user){
                unset($_SESSION['verify_email']);
                $error = 'Tài khoản không còn tồn tại. Hãy tạo lại.';
                $step = 1;
            } elseif(!empty($user['email_verified_at'])){
                unset($_SESSION['verify_email']);
                $error = 'Email này đã được xác minh trước đó. Hãy đăng nhập.';
                $step = 1;
            } else {
                $res = verifyEmailOtp($pdo, $user, $otp);
                if($res['ok']){
                    unset($_SESSION['verify_email']);
                    session_regenerate_id(true);
                    $_SESSION['user_id']   = (int)$user['id'];
                    $_SESSION['first_name']= $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                    $_SESSION['email']     = $user['email'];
                    $_SESSION['role']      = $user['role'] ?? 'user';
                    header('Location: index.php?verified=1');
                    exit;
                } else {
                    $error = $res['error'];
                    $step = 2;
                }
            }
        }
    }
}

$displayEmail = $_SESSION['verify_email'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Xác minh email — Chợ Gia Dụng</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,ital,wght@9..144,0,600;9..144,0,700;9..144,1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
:root{--paper:#fdf8f1;--paper2:#f5ece0;--line:#eadfd1;--ink:#1c1916;--muted:#7a6e60;--terracotta:#c45b2f;--terracotta2:#a84522;--cream:#fffaf3}
*{font-family:'Inter',system-ui,sans-serif}
.serif{font-family:'Fraunces',serif;letter-spacing:-.02em}
body{background:var(--paper);color:var(--ink)}
.card{background:white;border:1px solid var(--line);border-radius:24px}
.input{border:1px solid var(--line);background:var(--cream);border-radius:999px;height:44px;padding:0 16px;outline:none;width:100%;font-size:14px}
.input:focus{border-color:#d8cabd;box-shadow:0 0 0 4px rgba(232,220,200,.45);background:white}
.otp-input{letter-spacing:14px;text-align:center;font-size:24px;font-weight:600;font-family:'Fraunces',serif}
.btn-terra{background:var(--terracotta);color:white;border-radius:999px;transition:.2s}
.btn-terra:hover{background:var(--terracotta2);transform:translateY(-1px)}
.pill{border:1px solid var(--line);background:var(--cream);border-radius:999px}
.label{font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
</style>
<link rel="stylesheet" href="assets/theme.css">
</head>
<body class="auth-page min-h-screen flex flex-col antialiased">
<header class="header border-b border-[var(--line)] bg-[rgba(253,248,241,.92)] backdrop-blur sticky top-0 z-40">
  <div class="max-w-[1160px] mx-auto px-4 py-4 flex items-center justify-between">
    <a href="index.php" class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-[#1c1916] text-[#fdf8f1] grid place-items-center font-bold">cg</span><span class="serif text-[18px] font-bold">Chợ Gia Dụng</span></a>
    <a href="login.php" class="text-sm hover:underline underline-offset-4">← Về đăng nhập</a>
  </div>
</header>

<div class="flex-1 grid lg:grid-cols-[1.05fr_.95fr] max-w-[1160px] mx-auto w-full">
  <div class="auth-visual hidden lg:flex flex-col justify-end px-10 py-12" style="background-image:url('assets/img/teapot.jpg')">
    <div class="rise">
      <div class="inline-flex items-center gap-2 pill px-3.5 py-1.5 text-xs w-fit"><i class="fa-regular fa-envelope text-[10px]"></i> Xác minh email để kích hoạt</div>
      <h1 class="serif text-[46px] leading-[.92] mt-5 text-[#f7f2e9]">Một mã nhỏ,<br><span class="italic font-normal text-[#e9a978]">bếp mở cửa ngay.</span></h1>
      <p class="text-sm text-[var(--muted)] leading-6 mt-4 max-w-[42ch]">Tụi mình gửi mã 6 số tới email bạn vừa đăng ký. Nhập đúng mã là tài khoản được kích hoạt và tự đăng nhập luôn.</p>
    </div>
    <div class="mt-8 grid gap-3">
      <div class="card p-4 flex gap-3 items-center"><span class="w-10 h-10 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center serif font-bold">1</span><div><div class="text-sm font-medium">Mở hộp thư</div><div class="text-xs text-[var(--muted)]">Tìm thư “Mã xác minh email” của Chợ Gia Dụng</div></div></div>
      <div class="card p-4 flex gap-3 items-center"><span class="w-10 h-10 rounded-full bg-[var(--paper2)] border border-[var(--line)] grid place-items-center serif font-bold">2</span><div><div class="text-sm font-medium">Nhập mã 6 số</div><div class="text-xs text-[var(--muted)]">Mã sống 10 phút, sai 5 lần là tự khóa</div></div></div>
      <div class="bg-black/35 border border-white/15 backdrop-blur-md text-[#f7f2e9] rounded-2xl p-5 mt-2">
        <div class="text-sm font-medium">“Không thấy thư đâu? Lục thêm mục Spam hoặc Quảng cáo nhé — đôi khi thư bị lạc đường một chút.”</div>
        <div class="text-xs text-white/60 mt-2">— Đội Chợ Gia Dụng</div>
      </div>
    </div>
  </div>

  <div class="px-4 py-8 lg:py-12 lg:pl-8 flex flex-col justify-center">
    <div class="card p-6 md:p-8">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h2 class="serif text-[26px] leading-none">Xác minh email</h2>
          <p class="text-sm text-[var(--muted)] mt-2"><?php echo $step===1 ? 'Bước 1 trên 2 — nhập email đã đăng ký.' : 'Bước 2 trên 2 — nhập mã OTP tụi mình vừa gửi.'; ?></p>
        </div>
        <span class="hidden md:inline-flex items-center gap-1.5 pill px-3 py-1.5 text-xs"><span class="w-1.5 h-1.5 rounded-full bg-[#2e7d32]"></span> Bước <?php echo $step; ?>/2</span>
      </div>

      <?php if($notice): ?><div class="mt-5 bg-[var(--paper)] border border-[var(--line)] text-[var(--ink)] px-4 py-3 rounded-2xl text-sm"><?php echo htmlspecialchars($notice); ?></div><?php endif; ?>
      <?php if($error): ?><div class="mt-5 bg-[#fdf0e8] border border-[#f0d0c0] text-[#7a3a20] px-4 py-3 rounded-2xl text-sm"><?php echo $error; ?></div><?php endif; ?>
      <?php if($success): ?><div class="mt-5 bg-[#eef3ea] border border-[#cde0c7] text-[#2e5937] px-4 py-3 rounded-2xl text-sm"><?php echo $success; ?></div><?php endif; ?>

      <?php if($step===1): ?>
      <!-- BƯỚC 1: EMAIL -->
      <form method="post" class="mt-6 space-y-4">
        <?php echo csrfField(); ?>
        <input type="hidden" name="action" value="send_code">
        <div><label class="label">Email đã đăng ký</label><input type="email" name="email" required placeholder="ban@email.com" autofocus class="input mt-1"></div>
        <button class="btn-terra w-full py-3.5 text-sm font-semibold mt-2"><i class="fa-regular fa-paper-plane mr-2"></i>Gửi mã xác minh</button>
        <div class="text-center text-sm text-[var(--muted)]">Chưa có tài khoản? <a href="register.php" class="font-semibold text-[var(--ink)] underline underline-offset-4">Tạo tài khoản</a></div>
      </form>
      <?php else: ?>
      <!-- BƯỚC 2: NHẬP OTP -->
      <form method="post" class="mt-6 space-y-4">
        <?php echo csrfField(); ?>
        <input type="hidden" name="action" value="verify_code">
        <div class="bg-[var(--paper)] border border-[var(--line)] rounded-2xl px-4 py-3 text-sm flex items-center gap-2">
          <i class="fa-regular fa-envelope text-[var(--muted)]"></i>
          <span>Mã gửi tới <b><?php echo maskEmail($displayEmail); ?></b></span>
          <a href="verify-email.php?change=1" class="ml-auto text-xs underline underline-offset-4 text-[var(--terracotta)]">Đổi email</a>
        </div>
        <div><label class="label">Mã OTP (6 số)</label><input name="otp" required inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="••••••" autofocus class="input mt-1 otp-input"></div>
        <button class="btn-terra w-full py-3.5 text-sm font-semibold mt-2"><i class="fa-solid fa-circle-check mr-2"></i>Xác minh &amp; kích hoạt tài khoản</button>
      </form>
      <form method="post" class="text-center mt-3">
        <?php echo csrfField(); ?><input type="hidden" name="action" value="resend_code">
        <button class="text-xs underline underline-offset-4 text-[var(--muted)] hover:text-[var(--ink)]">Không nhận được mã? Gửi lại</button>
      </form>
      <?php endif; ?>

      <div class="text-xs text-center text-[var(--muted)] mt-5">Mã bảo mật được lưu dạng băm, không ai đọc được · Tối đa 3 lần gửi / 15 phút</div>
    </div>
    <div class="text-center text-xs text-[var(--muted)] mt-4">© 2024 Chợ Gia Dụng · Gốm — Gang — Gỗ</div>
  </div>
</div>
<script src="assets/app.js"></script>
</body>
</html>
