<?php
/**
 * Front Controller (Router chính) của Website Homestay TV.
 * Điều hướng yêu cầu tới đúng Controller theo tham số ?page=...
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$pdo = getDB();
$page = trim((string) ($_GET['page'] ?? 'home'));

switch ($page) {
    case 'home':
        require_once __DIR__ . '/controllers/HomeController.php';
        (new HomeController($pdo))->index();
        break;

    case 'rooms':
        require_once __DIR__ . '/controllers/RoomController.php';
        (new RoomController($pdo))->index();
        break;

    case 'room_detail':
        require_once __DIR__ . '/controllers/RoomController.php';
        (new RoomController($pdo))->detail();
        break;

    case 'booking':
        require_once __DIR__ . '/controllers/BookingController.php';
        (new BookingController($pdo))->createForm();
        break;

    case 'booking_confirm':
        require_once __DIR__ . '/controllers/BookingController.php';
        (new BookingController($pdo))->confirm();
        break;

    case 'lookup':
        require_once __DIR__ . '/controllers/BookingController.php';
        (new BookingController($pdo))->lookup();
        break;

    case 'contact':
        require_once __DIR__ . '/controllers/ContactController.php';
        (new ContactController($pdo))->index();
        break;

    case 'admin_login':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->login();
        break;

    case 'admin_logout':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->logout();
        break;

    case 'admin_dashboard':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->dashboard();
        break;

    case 'admin_rooms':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->rooms();
        break;

    case 'admin_amenities':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->amenities();
        break;

    case 'admin_bookings':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->bookings();
        break;

    case 'admin_contacts':
        require_once __DIR__ . '/controllers/AdminController.php';
        (new AdminController($pdo))->contacts();
        break;

    default:
        http_response_code(404);
        require_once __DIR__ . '/controllers/HomeController.php';
        set_flash('warning', 'Trang bạn tìm kiếm không tồn tại, đã chuyển về Trang chủ.');
        (new HomeController($pdo))->index();
        break;
}
