<?php
/**
 * Controller Trang quản trị (Admin): Đăng nhập, Thống kê, Quản lý Phòng, Tiện ích, Đơn đặt phòng, Liên hệ.
 */

require_once dirname(__DIR__) . '/models/RoomModel.php';
require_once dirname(__DIR__) . '/models/BookingModel.php';
require_once dirname(__DIR__) . '/models/AmenityModel.php';
require_once dirname(__DIR__) . '/models/ContactModel.php';

class AdminController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function login(): void
    {
        if (is_admin_logged_in()) {
            redirect_to(url_page('admin_dashboard'));
        }

        $identifier = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                $error = 'Phiên đăng nhập hết hạn. Vui lòng thử lại.';
            } else {
                $identifier = trim((string) ($_POST['identifier'] ?? ''));
                $password = (string) ($_POST['password'] ?? '');

                if ($identifier === '' || $password === '') {
                    $error = 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.';
                } else {
                    $user = attempt_admin_login($this->pdo, $identifier, $password);
                    if ($user) {
                        set_flash('success', 'Xin chào ' . $user['full_name'] . '! Đăng nhập quản trị thành công.');
                        redirect_to(url_page('admin_dashboard'));
                    } else {
                        $error = 'Tài khoản hoặc mật khẩu chưa chính xác.';
                    }
                }
            }
        }

        render_view('admin/login', [
            'pageTitle'  => 'Đăng nhập Quản trị - ' . APP_NAME,
            'identifier' => $identifier,
            'error'      => $error,
        ], 'none');
    }

    public function logout(): void
    {
        logout_admin();
        set_flash('success', 'Bạn đã đăng xuất khỏi trang quản trị.');
        redirect_to(url_page('admin_login'));
    }

    public function dashboard(): void
    {
        require_admin();

        $bookingModel = new BookingModel($this->pdo);
        $roomModel = new RoomModel($this->pdo);
        $stats = $bookingModel->getDashboardStats();
        $recentBookings = $bookingModel->getRecent(6);
        $rooms = $roomModel->getAll();

        render_view('admin/dashboard', [
            'pageTitle'      => 'Bảng điều khiển - Quản trị ' . APP_NAME,
            'adminNav'       => 'dashboard',
            'stats'          => $stats,
            'recentBookings' => $recentBookings,
            'rooms'          => $rooms,
        ], 'admin');
    }

    public function rooms(): void
    {
        require_admin();
        $roomModel = new RoomModel($this->pdo);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Yêu cầu không hợp lệ (CSRF).');
                redirect_to(url_page('admin_rooms'));
            }

            $action = (string) ($_POST['action'] ?? '');

            if ($action === 'delete') {
                $deleteId = (int) ($_POST['room_id'] ?? 0);
                $res = $roomModel->delete($deleteId);
                set_flash($res['ok'] ? 'success' : 'error', $res['message']);
                redirect_to(url_page('admin_rooms'));
            }

            if ($action === 'save') {
                $roomId = (int) ($_POST['room_id'] ?? 0);
                $allowedImages = array_keys(available_room_images());
                $imagePath = trim((string) ($_POST['image_path'] ?? 'assets/images/room-double.svg'));
                if (!in_array($imagePath, $allowedImages, true)) {
                    $imagePath = 'assets/images/room-double.svg';
                }

                $roomType = trim((string) ($_POST['room_type'] ?? 'double'));
                if (!in_array($roomType, ['single', 'double', 'family', 'bungalow'], true)) {
                    $roomType = 'double';
                }

                $status = trim((string) ($_POST['status'] ?? 'available'));
                if (!in_array($status, ['available', 'occupied', 'maintenance'], true)) {
                    $status = 'available';
                }

                $data = [
                    'room_code'         => strtoupper(trim((string) ($_POST['room_code'] ?? ''))),
                    'name'              => trim((string) ($_POST['name'] ?? '')),
                    'room_type'         => $roomType,
                    'price_per_night'   => (int) ($_POST['price_per_night'] ?? 0),
                    'area_sqm'          => (int) ($_POST['area_sqm'] ?? 25),
                    'max_guests'        => (int) ($_POST['max_guests'] ?? 2),
                    'bed_info'          => trim((string) ($_POST['bed_info'] ?? '')),
                    'amenities_text'    => trim((string) ($_POST['amenities_text'] ?? '')),
                    'short_description' => trim((string) ($_POST['short_description'] ?? '')),
                    'description'       => trim((string) ($_POST['description'] ?? '')),
                    'image_path'        => $imagePath,
                    'status'            => $status,
                    'is_featured'       => isset($_POST['is_featured']) ? 1 : 0,
                ];

                if ($data['room_code'] === '') {
                    $errors[] = 'Vui lòng nhập mã phòng (ví dụ: TV-102).';
                } elseif ($roomModel->codeExists($data['room_code'], $roomId > 0 ? $roomId : null)) {
                    $errors[] = 'Mã phòng "' . $data['room_code'] . '" đã tồn tại.';
                }
                if ($data['name'] === '') {
                    $errors[] = 'Vui lòng nhập tên phòng.';
                }
                if ($data['price_per_night'] < 50000) {
                    $errors[] = 'Giá phòng mỗi đêm phải từ 50.000đ trở lên.';
                }
                if ($data['max_guests'] < 1 || $data['max_guests'] > 20) {
                    $errors[] = 'Sức chứa phải từ 1 đến 20 khách.';
                }
                if ($data['area_sqm'] < 10) {
                    $errors[] = 'Diện tích phòng phải từ 10 m² trở lên.';
                }
                if ($data['description'] === '') {
                    $data['description'] = $data['short_description'] ?: 'Không gian lưu trú tiện nghi tại Homestay TV.';
                }

                if (empty($errors)) {
                    if ($roomId > 0) {
                        $roomModel->update($roomId, $data);
                        set_flash('success', 'Đã cập nhật thông tin phòng "' . $data['name'] . '".');
                    } else {
                        $roomModel->create($data);
                        set_flash('success', 'Đã thêm mới phòng "' . $data['name'] . '" thành công.');
                    }
                    redirect_to(url_page('admin_rooms'));
                }
            }
        }

        $editId = (int) ($_GET['edit'] ?? 0);
        $editRoom = $editId > 0 ? $roomModel->findById($editId) : null;
        $rooms = $roomModel->getAll();

        render_view('admin/rooms', [
            'pageTitle' => 'Quản lý phòng - Quản trị ' . APP_NAME,
            'adminNav'  => 'rooms',
            'rooms'     => $rooms,
            'editRoom'  => $editRoom,
            'errors'    => $errors,
        ], 'admin');
    }

    public function amenities(): void
    {
        require_admin();
        $amenityModel = new AmenityModel($this->pdo);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Yêu cầu không hợp lệ (CSRF).');
                redirect_to(url_page('admin_amenities'));
            }

            $action = (string) ($_POST['action'] ?? '');

            if ($action === 'delete') {
                $amenityModel->delete((int) ($_POST['amenity_id'] ?? 0));
                set_flash('success', 'Đã xóa tiện ích thành công.');
                redirect_to(url_page('admin_amenities'));
            }

            if ($action === 'save') {
                $id = (int) ($_POST['amenity_id'] ?? 0);
                $category = trim((string) ($_POST['category'] ?? 'facility'));
                if (!in_array($category, ['dining', 'transport', 'experience', 'facility'], true)) {
                    $category = 'facility';
                }
                $icon = trim((string) ($_POST['icon'] ?? 'sparkles'));
                if (!in_array($icon, ['utensils', 'flame', 'bike', 'car', 'camera', 'wifi', 'clock', 'sparkles'], true)) {
                    $icon = 'sparkles';
                }

                $data = [
                    'name'        => trim((string) ($_POST['name'] ?? '')),
                    'category'    => $category,
                    'icon'        => $icon,
                    'price_label' => trim((string) ($_POST['price_label'] ?? 'Miễn phí')),
                    'description' => trim((string) ($_POST['description'] ?? '')),
                    'is_active'   => isset($_POST['is_active']) ? 1 : 0,
                ];

                if ($data['name'] === '') {
                    $errors[] = 'Vui lòng nhập tên tiện ích / dịch vụ.';
                }
                if ($data['description'] === '') {
                    $errors[] = 'Vui lòng nhập mô tả tiện ích.';
                }

                if (empty($errors)) {
                    if ($id > 0) {
                        $amenityModel->update($id, $data);
                        set_flash('success', 'Đã cập nhật tiện ích "' . $data['name'] . '".');
                    } else {
                        $amenityModel->create($data);
                        set_flash('success', 'Đã thêm tiện ích "' . $data['name'] . '".');
                    }
                    redirect_to(url_page('admin_amenities'));
                }
            }
        }

        $editId = (int) ($_GET['edit'] ?? 0);
        $editAmenity = $editId > 0 ? $amenityModel->findById($editId) : null;
        $amenities = $amenityModel->getAll();

        render_view('admin/amenities', [
            'pageTitle'   => 'Quản lý tiện ích - Quản trị ' . APP_NAME,
            'adminNav'    => 'amenities',
            'amenities'   => $amenities,
            'editAmenity' => $editAmenity,
            'errors'      => $errors,
        ], 'admin');
    }

    public function bookings(): void
    {
        require_admin();
        $bookingModel = new BookingModel($this->pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Yêu cầu không hợp lệ (CSRF).');
                redirect_to(url_page('admin_bookings'));
            }

            $bookingId = (int) ($_POST['booking_id'] ?? 0);
            $newStatus = trim((string) ($_POST['new_status'] ?? ''));

            if ($bookingId > 0 && $bookingModel->updateStatus($bookingId, $newStatus)) {
                $meta = booking_status_meta($newStatus);
                set_flash('success', 'Đã cập nhật trạng thái đơn đặt phòng thành "' . $meta['label'] . '".');
            } else {
                set_flash('error', 'Không thể cập nhật trạng thái đơn đặt phòng.');
            }
            $backStatus = trim((string) ($_POST['filter_status'] ?? ''));
            redirect_to(url_page('admin_bookings', $backStatus !== '' ? ['status' => $backStatus] : []));
        }

        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $bookings = $bookingModel->getAll($statusFilter !== '' ? $statusFilter : null);
        $stats = $bookingModel->getDashboardStats();

        render_view('admin/bookings', [
            'pageTitle'    => 'Quản lý đơn đặt phòng - Quản trị ' . APP_NAME,
            'adminNav'     => 'bookings',
            'bookings'     => $bookings,
            'statusFilter' => $statusFilter,
            'stats'        => $stats,
        ], 'admin');
    }

    public function contacts(): void
    {
        require_admin();
        $contactModel = new ContactModel($this->pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Yêu cầu không hợp lệ (CSRF).');
                redirect_to(url_page('admin_contacts'));
            }

            $action = (string) ($_POST['action'] ?? '');
            $contactId = (int) ($_POST['contact_id'] ?? 0);

            if ($action === 'mark_replied' && $contactId > 0) {
                $contactModel->updateStatus($contactId, 'replied');
                set_flash('success', 'Đã đánh dấu liên hệ là Đã phản hồi.');
            } elseif ($action === 'mark_new' && $contactId > 0) {
                $contactModel->updateStatus($contactId, 'new');
                set_flash('success', 'Đã chuyển lại trạng thái Mới.');
            } elseif ($action === 'delete' && $contactId > 0) {
                $contactModel->delete($contactId);
                set_flash('success', 'Đã xóa tin nhắn liên hệ.');
            }
            redirect_to(url_page('admin_contacts'));
        }

        $contacts = $contactModel->getAll();

        render_view('admin/contacts', [
            'pageTitle' => 'Quản lý liên hệ - Quản trị ' . APP_NAME,
            'adminNav'  => 'contacts',
            'contacts'  => $contacts,
        ], 'admin');
    }
}
