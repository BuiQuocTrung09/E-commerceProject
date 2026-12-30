<?php
/*
 * Cấu hình gửi email qua EmailJS (https://www.emailjs.com).
 *
 * Cách làm:
 *   1. Sao chép file này thành  Home/config.local.php
 *   2. Điền 4 giá trị lấy trong EmailJS dashboard:
 *        - Account → General → API Keys : Public Key, Private Key
 *        - Email Services               : Service ID
 *        - Email Templates              : Template ID
 * File config.local.php đã nằm trong .gitignore nên KHÔNG bị đẩy lên GitHub.
 *
 * Template EmailJS cần có:
 *   To Email : {{to_email}}
 *   Subject  : {{subject}}
 *   Content  : {{{message}}}   (mở chế độ code <> rồi dán, 3 dấu ngoặc để giữ HTML)
 *   (tùy chọn) From name: {{from_name}} · Reply To: {{reply_to}}
 *   (tùy chọn) Tab Attachments → Variable Attachment:
 *              Parameter name: invoice_file · Filename: {{invoice_name}} · Content type: text/html
 */
define('EMAILJS_SERVICE_ID',  'service_xxxxxxx');
define('EMAILJS_TEMPLATE_ID', 'template_xxxxxxx');
define('EMAILJS_PUBLIC_KEY',  'xxxxxxxxxxxxxxxxxxxx');
define('EMAILJS_PRIVATE_KEY', 'xxxxxxxxxxxxxxxx'); // Private Key (accessToken), cần khi bật "Use secure API"
