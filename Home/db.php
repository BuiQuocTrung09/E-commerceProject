<?php
$host = 'localhost';
$username = 'root';
$password = ''; 
$dbname = 'ShopGiaDung'; 

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Bảng users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(50) NOT NULL,
        last_name VARCHAR(50) NOT NULL,
        gender ENUM('male','female','other') DEFAULT 'other',
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20),
        address VARCHAR(255),
        city VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'user',
        email_verified_at DATETIME DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (email),
        INDEX (phone)
    )");

    // Cột role cho DB cũ
    $uCols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN,0);
    if(!in_array('role',$uCols)) $pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user'");

    // Cột xác minh email cho DB cũ: tài khoản đã có từ trước coi như đã xác minh
    if(!in_array('email_verified_at',$uCols)){
        $pdo->exec("ALTER TABLE users ADD COLUMN email_verified_at DATETIME DEFAULT NULL AFTER role");
        $pdo->exec("UPDATE users SET email_verified_at=NOW() WHERE email_verified_at IS NULL");
    }

    // Bảng lưu mã OTP đặt lại mật khẩu
    $pdo->exec("CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        otp_hash VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        attempts TINYINT DEFAULT 0,
        used TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Bảng lưu mã OTP xác minh email khi đăng ký
    $pdo->exec("CREATE TABLE IF NOT EXISTS email_verifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        otp_hash VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        attempts TINYINT DEFAULT 0,
        used TINYINT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT,
        name VARCHAR(150) NOT NULL,
        slug VARCHAR(150) DEFAULT NULL,
        price DECIMAL(10,2) NOT NULL,
        old_price DECIMAL(10,2) DEFAULT NULL,
        image VARCHAR(255) DEFAULT NULL,
        description TEXT,
        stock INT DEFAULT 100,
        rating DECIMAL(2,1) DEFAULT 4.5,
        review_count INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_category 
            FOREIGN KEY (category_id) 
            REFERENCES categories(id) 
            ON DELETE SET NULL 
            ON UPDATE CASCADE
    )");

    // Thêm cột nếu thiếu (cho DB cũ)
    $cols = $pdo->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN,0);
    $adds = [];
    if(!in_array('slug',$cols)) $adds[] = "ADD COLUMN slug VARCHAR(150) DEFAULT NULL";
    if(!in_array('old_price',$cols)) $adds[] = "ADD COLUMN old_price DECIMAL(10,2) DEFAULT NULL";
    if(!in_array('stock',$cols)) $adds[] = "ADD COLUMN stock INT DEFAULT 100";
    if(!in_array('rating',$cols)) $adds[] = "ADD COLUMN rating DECIMAL(2,1) DEFAULT 4.5";
    if(!in_array('review_count',$cols)) $adds[] = "ADD COLUMN review_count INT DEFAULT 0";
    if($adds){
        $pdo->exec("ALTER TABLE products ".implode(', ',$adds));
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL, 
        total_price DECIMAL(12,2) NOT NULL, 
        shipping_address VARCHAR(255) NOT NULL, 
        phone VARCHAR(20) NOT NULL, 
        status VARCHAR(50) DEFAULT 'Pending', 
        shipping_method VARCHAR(50) DEFAULT 'standard',
        payment_method VARCHAR(50) DEFAULT 'cod',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    // thêm cột mới cho orders nếu thiếu
    $oCols = $pdo->query("SHOW COLUMNS FROM orders")->fetchAll(PDO::FETCH_COLUMN,0);
    $oAdds=[];
    if(!in_array('shipping_method',$oCols)) $oAdds[]="ADD COLUMN shipping_method VARCHAR(50) DEFAULT 'standard'";
    if(!in_array('payment_method',$oCols)) $oAdds[]="ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod'";
    if(!in_array('notes',$oCols)) $oAdds[]="ADD COLUMN notes TEXT";
    if($oAdds) $pdo->exec("ALTER TABLE orders ".implode(', ',$oAdds));

    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL, 
        product_id INT NOT NULL, 
        quantity INT NOT NULL, 
        price DECIMAL(10,2) NOT NULL, 
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id)
    )");

    // Seed categories
    $cnt = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if($cnt == 0){
        $pdo->exec("INSERT INTO categories (name, slug) VALUES
            ('Nồi & Chảo','noi-chao'),
            ('Bát Đĩa','bat-dia'),
            ('Dọn Dẹp','don-dep'),
            ('Chiếu Sáng','chieu-sang')
        ");
    }

    // Seed products
    $cnt = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if($cnt == 0){
        $pdo->exec("INSERT INTO products (category_id, name, slug, price, old_price, image, description, stock, rating, review_count) VALUES
            (1,'Bộ Nồi 5 Chiếc Cao Cấp','bo-noi-5-chiec',299000,450000,NULL,'Nồi chảo cao cấp, an toàn cho sức khỏe. Phân phối nhiệt đều, tiết kiệm năng lượng.',245,4.0,120),
            (2,'Bộ Bát Đĩa 24 Chiếc Trắng','bo-bat-dia-24',199000,350000,NULL,'Bộ bát đĩa 24 chiếc men sứ trắng, bền đẹp, an toàn.',180,4.8,85),
            (3,'Bộ Lau Nhà 3 Màu Đa Năng','bo-lau-nha-3-mau',89000,150000,NULL,'Bộ lau nhà 360 độ, vắt khô nhanh, cán inox.',320,4.2,56),
            (4,'Bộ Đèn LED Thông Minh','bo-den-led',450000,650000,NULL,'Đèn LED thông minh điều khiển qua app, đổi 16 triệu màu.',95,5.0,200),
            (1,'Tủ Lạnh Tủ Đông Combo','tu-lanh-combo',1299000,1899000,NULL,'Combo tủ lạnh mini + tủ đông, tiết kiệm điện.',40,4.3,78),
            (4,'Quạt Điều Hòa Không Khí','quat-dieu-hoa',599000,799000,NULL,'Quạt điều hòa hơi nước, làm mát nhanh, ít ồn.',60,4.9,156),
            (1,'Bình Đun Siêu Tốc','binh-dun-sieu-toc',179000,229000,NULL,'Bình đun 1.7L, inox 304, tự ngắt khi sôi.',210,4.1,92),
            (1,'Lò Vi Sóng Điện Tử','lo-vi-song',799000,1199000,NULL,'Lò vi sóng 23L, nướng + vi sóng, hẹn giờ.',35,4.9,134),
            (1,'Nồi Cơm Điện Thông Minh','noi-com-dien',699000,999000,NULL,'Nồi cơm 1.8L, lòng nồi chống dính, hẹn giờ.',88,4.0,210),
            (3,'Bàn Ủi Hơi Nước Tự Động','ban-ui-hoi-nuoc',549000,799000,NULL,'Bàn ủi hơi nước công suất 2400W, chống nhỏ giọt.',55,5.0,89),
            (3,'Máy Rửa Chén Tự Động','may-rua-chen',1949000,2499000,NULL,'Máy rửa chén 12 bộ, tiết kiệm nước, sấy khô.',20,4.8,145),
            (1,'Máy Hút Mùi Mạnh','may-hut-mui',1799000,2499000,NULL,'Máy hút mùi kính cong, lực hút 1200m3/h.',30,4.2,112)
        ");
    }

    // Seed tài khoản admin (đăng nhập: admin@chopgiadung.vn / Admin123)
    $chk = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $chk->execute(['admin@chopgiadung.vn']);
    if(!$chk->fetch()){
        $ins = $pdo->prepare("INSERT INTO users (first_name,last_name,gender,email,phone,address,city,password,role,email_verified_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())");
        $ins->execute(['Trung','Quốc','male','admin@chopgiadung.vn','02838238888','Số 1 Lò Rèn','Hà Nội',password_hash('Admin123',PASSWORD_DEFAULT),'admin']);
    }

} catch (PDOException $e) {
    die("Lỗi khởi tạo Database: " . $e->getMessage());
}

// Helper functions
if(!function_exists('formatPrice')){
    function formatPrice($price){
        return number_format((float)$price,0,',','.') . 'đ';
    }
}
if(!function_exists('getCartCount')){
    function getCartCount(){
        if(empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) return 0;
        return array_sum($_SESSION['cart']);
    }
}
if(!function_exists('getDisplayName')){
    function getDisplayName(){
        if(!empty($_SESSION['first_name'])) return htmlspecialchars($_SESSION['first_name']. (empty($_SESSION['last_name'])?'':' '.$_SESSION['last_name']));
        if(!empty($_SESSION['email'])) return htmlspecialchars(explode('@',$_SESSION['email'])[0]);
        return 'Tài khoản';
    }
}
if(!function_exists('isLoggedIn')){
    function isLoggedIn(){ return !empty($_SESSION['user_id']); }
}
if(!function_exists('isAdmin')){
    function isAdmin(){ return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin'; }
}
if(!function_exists('requireAdmin')){
    function requireAdmin(){
        if(!isLoggedIn()){ header('Location: login.php?redirect=admin.php'); exit; }
        if(!isAdmin()){
            http_response_code(403);
            echo '<div style="font-family:sans-serif;max-width:560px;margin:80px auto;text-align:center">';
            echo '<h1 style="font-size:22px">403 — Chỉ dành cho quản trị viên</h1>';
            echo '<p style="color:#7a6e60">Tài khoản của bạn không có quyền truy cập trang này.</p>';
            echo '<a href="index.php" style="color:#c45b2f">← Về trang chủ</a></div>';
            exit;
        }
    }
}

/* ---------- CSRF ---------- */
if(!function_exists('csrfToken')){
    function csrfToken(){
        if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
        return $_SESSION['csrf'];
    }
}
if(!function_exists('csrfField')){
    function csrfField(){ return '<input type="hidden" name="csrf" value="'.csrfToken().'">'; }
}
if(!function_exists('csrfCheck')){
    function csrfCheck(){
        if(($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')){
            http_response_code(419);
            die('Phiên không hợp lệ, vui lòng tải lại trang.');
        }
    }
}

/* ---------- Gửi email qua EmailJS REST API (không cần Composer) ---------- */
if(!function_exists('emailJsConfig')){
    /**
     * Đọc cấu hình EmailJS: ưu tiên Home/config.local.php, sau đó đến biến môi trường.
     * Trả về ['service_id', 'template_id', 'public_key', 'private_key'].
     */
    function emailJsConfig(){
        static $cfg = null;
        if($cfg !== null) return $cfg;
        $cfg = ['service_id'=>'', 'template_id'=>'', 'public_key'=>'', 'private_key'=>''];
        $cfgFile = __DIR__.'/config.local.php';
        if(is_file($cfgFile)){
            require_once $cfgFile;
            if(defined('EMAILJS_SERVICE_ID'))  $cfg['service_id']  = (string)EMAILJS_SERVICE_ID;
            if(defined('EMAILJS_TEMPLATE_ID')) $cfg['template_id'] = (string)EMAILJS_TEMPLATE_ID;
            if(defined('EMAILJS_PUBLIC_KEY'))  $cfg['public_key']  = (string)EMAILJS_PUBLIC_KEY;
            if(defined('EMAILJS_PRIVATE_KEY')) $cfg['private_key'] = (string)EMAILJS_PRIVATE_KEY;
        }
        $envMap = [
            'service_id'  => 'EMAILJS_SERVICE_ID',
            'template_id' => 'EMAILJS_TEMPLATE_ID',
            'public_key'  => 'EMAILJS_PUBLIC_KEY',
            'private_key' => 'EMAILJS_PRIVATE_KEY',
        ];
        foreach($envMap as $key => $envName){
            if($cfg[$key] === '' && getenv($envName)) $cfg[$key] = (string)getenv($envName);
        }
        return $cfg;
    }
}
if(!function_exists('sendEmail')){
    /**
     * Gửi email qua EmailJS: POST https://api.emailjs.com/api/v1.0/email/send
     * Cấu hình: Home/config.local.php (hoặc biến môi trường EMAILJS_*).
     *
     * Template EmailJS cần có các biến:
     *   - To Email: {{to_email}}
     *   - Subject:  {{subject}}
     *   - Content (chế độ code <>): {{{message}}}   (3 dấu ngoặc để giữ HTML)
     *   - tùy chọn: {{from_name}}, {{reply_to}}
     * Đính kèm hóa đơn (tùy chọn): trong tab Attachments của template, thêm
     *   Variable Attachment: Parameter name = invoice_file, Filename = {{invoice_name}},
     *   Content type = text/html.
     *
     * Trả về true nếu gửi thành công, false nếu thất bại / chưa cấu hình.
     * $attachments: [['filename' => 'HoaDon.html', 'content' => base64_encode($bytes)], ...]
     */
    function sendEmail($toEmail, $subject, $htmlBody, $attachments = []){
        $cfg = emailJsConfig();
        $ready = $cfg['service_id'] !== '' && $cfg['template_id'] !== '' && $cfg['public_key'] !== '';
        if(!$ready){
            // Chưa cấu hình EmailJS — ghi ra file log để thử locally (kèm nội dung để đọc được OTP)
            $plain = html_entity_decode(strip_tags(str_replace(['</p>','</div>','</tr>','<br>','<br/>','<br />'],["\n","\n","\n","\n","\n","\n"], $htmlBody)), ENT_QUOTES, 'UTF-8');
            $files = $attachments ? ' | FILES: '.implode(', ', array_column($attachments, 'filename')) : '';
            @file_put_contents(__DIR__.'/otp_dev.log', date('Y-m-d H:i:s')." | TO: $toEmail | SUBJECT: $subject".$files."\n".trim($plain)."\n----\n", FILE_APPEND);
            return false;
        }
        $params = [
            'to_email'  => $toEmail,
            'subject'   => $subject,
            'message'   => $htmlBody,
            'from_name' => 'Chợ Gia Dụng',
            'reply_to'  => 'info@chopgiadung.vn',
        ];
        // File đính kèm: chỉ có tác dụng khi template có Variable Attachment tên "invoice_file"
        if($attachments){
            $a = $attachments[0];
            $params['invoice_file'] = $a['content'];   // nội dung Base64
            $params['invoice_name'] = $a['filename'];
        }
        $data = [
            'service_id'      => $cfg['service_id'],
            'template_id'     => $cfg['template_id'],
            'user_id'         => $cfg['public_key'],
            'template_params' => $params,
        ];
        if($cfg['private_key'] !== '') $data['accessToken'] = $cfg['private_key'];

        $ch = curl_init('https://api.emailjs.com/api/v1.0/email/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        ]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if($code !== 200){
            // Ghi lỗi để dễ kiểm tra khi cấu hình sai service/template/key
            @file_put_contents(__DIR__.'/otp_dev.log', date('Y-m-d H:i:s')." | EMAILJS ERROR $code | TO: $toEmail | ".substr((string)$resp,0,300)."\n", FILE_APPEND);
            return false;
        }
        return true;
    }
}

/* ---------- Email template ấm, giống nhận diện cửa hàng ---------- */
if(!function_exists('emailWrap')){
    /** $footNote: null = câu mặc định cho email OTP; chuỗi khác = thay câu đó ('' để bỏ). */
    function emailWrap($title, $innerHtml, $footNote = null){
        if($footNote === null){
            $footNote = 'Nếu bạn không yêu cầu việc này, cứ bỏ qua email — tài khoản của bạn vẫn an toàn.';
        }
        return '<div style="background:#fdf8f1;padding:28px 12px;font-family:Arial,Helvetica,sans-serif">'
            .'<div style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #eadfd1;border-radius:18px;overflow:hidden">'
            .'<div style="background:#1c1916;padding:20px 26px;color:#fdf8f1;font-size:15px;font-weight:bold">Chợ Gia Dụng</div>'
            .'<div style="padding:26px;color:#1c1916">'
            .'<h2 style="margin:0 0 12px;font-size:20px">'.$title.'</h2>'
            .$innerHtml
            .($footNote !== '' ? '<p style="color:#7a6e60;font-size:12px;margin-top:22px">'.$footNote.'</p>' : '')
            .'</div>'
            .'<div style="background:#fdf8f1;padding:14px 26px;color:#7a6e60;font-size:11px;border-top:1px solid #eadfd1">© '.date('Y').' Chợ Gia Dụng · Gốm — Gang — Gỗ — Giấy</div>'
            .'</div></div>';
    }
}

if(!function_exists('otpBoxHtml')){
    /** Ô hiển thị mã OTP 6 số trong email. */
    function otpBoxHtml($otp){
        return '<div style="background:#fdf8f1;border:1px solid #eadfd1;border-radius:14px;text-align:center;padding:18px;margin:18px 0"><span style="font-size:32px;letter-spacing:10px;font-weight:bold;color:#c45b2f">'.htmlspecialchars($otp).'</span></div>';
    }
}

/* ---------- OTP xác minh email khi đăng ký ---------- */
if(!function_exists('issueEmailVerifyOtp')){
    /**
     * Tạo mã OTP 6 số xác minh email, lưu dạng băm và gửi cho user.
     * Trả về: 'ok' | 'limit' (quá 3 lần / 15 phút) | 'send_failed'.
     */
    function issueEmailVerifyOtp(PDO $pdo, array $user){
        $recent = $pdo->prepare("SELECT COUNT(*) FROM email_verifications WHERE user_id=? AND created_at > (NOW() - INTERVAL 15 MINUTE)");
        $recent->execute([$user['id']]);
        if((int)$recent->fetchColumn() >= 3) return 'limit';

        $otp  = (string)random_int(100000, 999999);
        $hash = hash('sha256', $otp);
        // Vô hiệu mọi mã cũ đang chờ
        $pdo->prepare("UPDATE email_verifications SET used=1 WHERE user_id=? AND used=0")->execute([$user['id']]);
        $ins = $pdo->prepare("INSERT INTO email_verifications (user_id, otp_hash, expires_at) VALUES (?,?,?)");
        $ins->execute([$user['id'], $hash, date('Y-m-d H:i:s', time()+600)]);

        $name = trim(($user['first_name'] ?? '').' '.($user['last_name'] ?? ''));
        $sent = sendEmail(
            $user['email'],
            'Mã xác minh email — Chợ Gia Dụng',
            emailWrap(
                'Xác minh email của bạn',
                '<p style="font-size:14px;color:#3a332d;line-height:22px">Chào '.htmlspecialchars($name ?: 'bạn').', tài khoản Chợ Gia Dụng vừa được tạo. Nhập mã này ở trang xác minh để kích hoạt tài khoản (hiệu lực <b>10 phút</b>):</p>'
                .otpBoxHtml($otp)
                .'<p style="font-size:13px;color:#7a6e60">Không phải bạn tạo tài khoản? Cứ bỏ qua email — tài khoản sẽ không được kích hoạt. Đừng chia sẻ mã này với ai.</p>'
            )
        );
        return $sent ? 'ok' : 'send_failed';
    }
}
if(!function_exists('verifyEmailOtp')){
    /**
     * Kiểm tra mã OTP xác minh email. Đúng thì đánh dấu email_verified_at.
     * Trả về ['ok' => bool, 'error' => string].
     */
    function verifyEmailOtp(PDO $pdo, array $user, $otp){
        $row = $pdo->prepare("SELECT * FROM email_verifications WHERE user_id=? AND used=0 ORDER BY id DESC LIMIT 1");
        $row->execute([$user['id']]);
        $rec = $row->fetch(PDO::FETCH_ASSOC);
        if(!$rec) return ['ok'=>false, 'error'=>'Không có mã nào đang chờ. Bấm "Gửi lại mã" nhé.'];
        if((int)$rec['attempts'] >= 5) return ['ok'=>false, 'error'=>'Bạn nhập sai quá 5 lần. Bấm "Gửi lại mã" để nhận mã mới.'];
        if(strtotime($rec['expires_at']) < time()) return ['ok'=>false, 'error'=>'Mã đã hết hạn (10 phút). Bấm "Gửi lại mã" nhé.'];
        if(!hash_equals($rec['otp_hash'], hash('sha256', $otp))){
            $pdo->prepare("UPDATE email_verifications SET attempts=attempts+1 WHERE id=?")->execute([$rec['id']]);
            $left = 5 - (int)$rec['attempts'] - 1;
            return ['ok'=>false, 'error'=>'Mã chưa đúng. Còn '.$left.' lần thử.'];
        }
        $pdo->beginTransaction();
        try{
            $pdo->prepare("UPDATE users SET email_verified_at=CURRENT_TIMESTAMP WHERE id=?")->execute([$user['id']]);
            $pdo->prepare("UPDATE email_verifications SET used=1 WHERE id=?")->execute([$rec['id']]);
            $pdo->commit();
        }catch(PDOException $e){
            $pdo->rollBack();
            return ['ok'=>false, 'error'=>'Lỗi hệ thống, thử lại nhé.'];
        }
        return ['ok'=>true, 'error'=>''];
    }
}

/* ---------- Thư xác nhận đơn hàng kèm hóa đơn ---------- */
if(!function_exists('moneyVnd')){
    function moneyVnd($n){ return number_format((float)$n, 0, ',', '.').'đ'; }
}
if(!function_exists('shippingLabel')){
    function shippingLabel($m){
        $map = ['standard'=>'Tiêu chuẩn (3–5 ngày)','express'=>'Nhanh (1–2 ngày)','same-day'=>'Trong ngày'];
        return $map[$m] ?? (string)$m;
    }
}
if(!function_exists('paymentLabel')){
    function paymentLabel($m){
        $map = ['cod'=>'Thanh toán khi nhận hàng (COD)','bank'=>'Chuyển khoản ngân hàng','credit-card'=>'Thẻ Visa / Mastercard','ewallet'=>'Ví điện tử (MoMo / ZaloPay)'];
        return $map[$m] ?? (string)$m;
    }
}
if(!function_exists('invoiceInfoHtml')){
    /** Bảng thông tin đơn hàng dùng chung cho email và file hóa đơn. */
    function invoiceInfoHtml(array $o){
        $muted = 'padding:3px 0;color:#7a6e60;width:38%;vertical-align:top';
        $cell  = 'padding:3px 0;vertical-align:top';
        $rows = [
            ['Mã đơn / hóa đơn', '<b>'.htmlspecialchars($o['code']).'</b>'],
            ['Ngày đặt', htmlspecialchars($o['date'])],
            ['Khách hàng', htmlspecialchars($o['customer_name'])],
            ['Email', htmlspecialchars($o['customer_email'])],
            ['Điện thoại', htmlspecialchars($o['phone'])],
            ['Giao tới', htmlspecialchars($o['address'])],
            ['Vận chuyển', htmlspecialchars(shippingLabel($o['shipping_method']))],
            ['Thanh toán', htmlspecialchars(paymentLabel($o['payment']))],
        ];
        if(!empty($o['notes'])) $rows[] = ['Ghi chú', htmlspecialchars($o['notes'])];
        $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;line-height:20px;margin:12px 0">';
        foreach($rows as $r){
            $html .= '<tr><td style="'.$muted.'">'.$r[0].'</td><td style="'.$cell.'">'.$r[1].'</td></tr>';
        }
        return $html.'</table>';
    }
}
if(!function_exists('invoiceTableHtml')){
    /** Bảng hàng hóa + tổng tiền của hóa đơn. */
    function invoiceTableHtml(array $o){
        $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin:12px 0">';
        $html .= '<tr style="background:#f5ece0;color:#3a332d;font-size:11px;text-transform:uppercase;letter-spacing:.06em">'
            .'<th align="left" style="padding:9px 10px">Sản phẩm</th>'
            .'<th align="center" style="padding:9px 10px">SL</th>'
            .'<th align="right" style="padding:9px 10px">Đơn giá</th>'
            .'<th align="right" style="padding:9px 10px">Thành tiền</th></tr>';
        foreach($o['items'] as $it){
            $html .= '<tr style="border-bottom:1px solid #eadfd1">'
                .'<td style="padding:9px 10px">'.htmlspecialchars($it['name']).'</td>'
                .'<td align="center" style="padding:9px 10px">'.(int)$it['qty'].'</td>'
                .'<td align="right" style="padding:9px 10px">'.moneyVnd($it['price']).'</td>'
                .'<td align="right" style="padding:9px 10px">'.moneyVnd($it['line']).'</td></tr>';
        }
        $html .= '</table>';
        $rows = [];
        $rows[] = ['Tạm tính', moneyVnd($o['subtotal'])];
        $rows[] = ['Vận chuyển ('.htmlspecialchars(shippingLabel($o['shipping_method'])).')', ((float)$o['shipping_cost'] <= 0 ? 'Miễn phí' : moneyVnd($o['shipping_cost']))];
        if((float)$o['discount'] > 0){
            $rows[] = ['Giảm giá'.(!empty($o['promo_code']) ? ' (mã '.htmlspecialchars($o['promo_code']).')' : ''), '-'.moneyVnd($o['discount'])];
        }
        $rows[] = ['<b>Tổng cộng</b>', '<b style="font-size:16px;color:#c45b2f">'.moneyVnd($o['total']).'</b>'];
        $html .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px">';
        foreach($rows as $r){
            $html .= '<tr><td style="padding:5px 10px">'.$r[0].'</td><td align="right" style="padding:5px 10px">'.$r[1].'</td></tr>';
        }
        return $html.'</table>';
    }
}
if(!function_exists('renderInvoiceDocument')){
    /** File hóa đơn HTML độc lập (đính kèm email, mở bằng trình duyệt / in ra được). */
    function renderInvoiceDocument(array $o){
        return '<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>Hóa đơn '.htmlspecialchars($o['code']).'</title>'
            .'<style>body{margin:0;background:#f5ece0;font-family:Arial,Helvetica,sans-serif;color:#1c1916}table{border-collapse:collapse}@media print{body{background:#fff}.sheet{border:0 !important;margin:0 !important}}</style></head><body>'
            .'<div class="sheet" style="max-width:720px;margin:24px auto;background:#fff;border:1px solid #eadfd1;border-radius:16px;padding:28px">'
            .'<table role="presentation" width="100%"><tr><td>'
            .'<div style="font-size:22px;font-weight:bold">Chợ Gia Dụng</div>'
            .'<div style="font-size:12px;color:#7a6e60;line-height:18px">Gốm — Gang — Gỗ — Giấy<br>info@chopgiadung.vn · (028) 3823 8888</div>'
            .'</td><td align="right" valign="top">'
            .'<div style="font-size:20px;font-weight:bold;letter-spacing:.06em">HÓA ĐƠN</div>'
            .'<div style="font-size:12px;color:#7a6e60">Số: '.htmlspecialchars($o['code']).'</div>'
            .'</td></tr></table>'
            .'<hr style="border:0;border-top:1px solid #eadfd1;margin:16px 0">'
            .invoiceInfoHtml($o)
            .invoiceTableHtml($o)
            .'<hr style="border:0;border-top:1px solid #eadfd1;margin:16px 0">'
            .'<p style="font-size:11px;color:#7a6e60;line-height:18px;margin:0">Cảm ơn bạn đã mua sắm tại Chợ Gia Dụng. Hóa đơn này được tạo tự động khi đặt hàng, dùng để đối chiếu và bảo hành (không phải hóa đơn GTGT). Cần hỗ trợ, trả lời email này hoặc nhắn info@chopgiadung.vn.</p>'
            .'</div></body></html>';
    }
}
if(!function_exists('renderOrderEmailHtml')){
    /** Nội dung email xác nhận đơn hàng (có bảng hóa đơn ngay trong thư). */
    function renderOrderEmailHtml(array $o){
        return emailWrap(
            'Đơn hàng '.htmlspecialchars($o['code']).' đã được nhận',
            '<p style="font-size:14px;color:#3a332d;line-height:22px">Cảm ơn <b>'.htmlspecialchars($o['customer_name']).'</b> đã đặt hàng tại Chợ Gia Dụng. Tụi mình đã nhận đơn và sẽ gói bằng giấy kraft, gửi đi trong 24h. Bạn sẽ nhận được thông báo khi đơn bắt đầu giao.</p>'
            .invoiceInfoHtml($o)
            .'<div style="font-size:14px;font-weight:bold;margin-top:18px">Hóa đơn của bạn</div>'
            .invoiceTableHtml($o)
            .'<p style="font-size:13px;color:#7a6e60;line-height:20px">Hóa đơn chi tiết được đính kèm trong email này (file <b>HoaDon-'.htmlspecialchars($o['code']).'.html</b>). Cần đổi địa chỉ hay ghi chú gì, trả lời email này trước khi đơn được giao nhé.</p>',
            ''
        );
    }
}
if(!function_exists('sendOrderConfirmationEmail')){
    /**
     * Gửi thư xác nhận đơn hàng kèm file hóa đơn cho khách.
     * $o: id, code, date, customer_name, customer_email, phone, address,
     *     items[['name','qty','price','line']], subtotal, discount, promo_code,
     *     shipping_cost, total, payment, shipping_method, notes.
     */
    function sendOrderConfirmationEmail(array $o){
        return sendEmail(
            $o['customer_email'],
            'Xác nhận đơn hàng '.$o['code'].' — kèm hóa đơn · Chợ Gia Dụng',
            renderOrderEmailHtml($o),
            [['filename' => 'HoaDon-'.$o['code'].'.html', 'content' => base64_encode(renderInvoiceDocument($o))]]
        );
    }
}

if(!function_exists('maskEmail')){
    function maskEmail($email){
        $at = strrpos($email,'@');
        if($at === false) return $email;
        $name = substr($email,0,$at);
        $domain = substr($email,$at);
        $keep = substr($name,0,1);
        $dots = substr_count($name,'.') + substr_count($name,'_');
        $dots = max(2,$dots);
        return $keep.str_repeat('•',$dots).$domain;
    }
}
?>
