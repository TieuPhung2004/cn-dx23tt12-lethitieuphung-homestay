<?php
/**
 * Cấu hình ứng dụng và kết nối CSDL cho Website Homestay TV
 * Tương thích mặc định với XAMPP (MySQL user: root, password rỗng).
 */

define('APP_NAME', 'Homestay TV');
define('APP_SLOGAN', 'Chốn dừng chân xanh mát giữa lòng Trà Vinh');
define('APP_ADDRESS', 'Số 126 Đường Nguyễn Thiện Thành, Phường 5, TP. Trà Vinh, Tỉnh Trà Vinh');
define('APP_PHONE', '0294 3856 789');
define('APP_HOTLINE', '0919 456 789');
define('APP_EMAIL', 'lienhe@homestaytv.vn');
define('APP_CHECKIN_TIME', '14:00');
define('APP_CHECKOUT_TIME', '12:00');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'homestay_tv_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

date_default_timezone_set('Asia/Ho_Chi_Minh');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
