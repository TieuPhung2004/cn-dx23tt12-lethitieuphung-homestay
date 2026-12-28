<?php
/**
 * Các hàm tiện ích dùng chung cho toàn hệ thống Homestay TV.
 * Tích hợp trực tiếp hàm tinhTienPhong() từ scr/tien_phong.php để đảm bảo thống nhất công thức tính đêm & tiền phòng.
 */

require_once dirname(__DIR__) . '/scr/tien_phong.php';

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function format_vnd($amount): string
{
    return number_format((int) $amount, 0, ',', '.') . ' đ';
}

function format_date_vn(?string $date): string
{
    if (!$date) {
        return '—';
    }
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', substr($date, 0, 10));
    return $dt ? $dt->format('d/m/Y') : e($date);
}

function format_datetime_vn(?string $datetime): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date('d/m/Y H:i', $ts) : e($datetime);
}

function url_page(string $page = 'home', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($query);
}

function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

function room_type_label(string $type): string
{
    $map = [
        'single'   => 'Phòng Đơn',
        'double'   => 'Phòng Đôi',
        'family'   => 'Phòng Gia Đình',
        'bungalow' => 'Bungalow Vườn',
    ];
    return $map[$type] ?? 'Phòng Tiêu Chuẩn';
}

function room_status_meta(string $status): array
{
    $map = [
        'available'   => ['label' => 'Còn trống', 'class' => 'badge-success'],
        'occupied'    => ['label' => 'Đang có khách', 'class' => 'badge-warning'],
        'maintenance' => ['label' => 'Đang bảo trì', 'class' => 'badge-danger'],
    ];
    return $map[$status] ?? ['label' => $status, 'class' => 'badge-muted'];
}

function booking_status_meta(string $status): array
{
    $map = [
        'pending'   => ['label' => 'Chờ xác nhận', 'class' => 'badge-warning'],
        'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'badge-success'],
        'completed' => ['label' => 'Đã hoàn thành', 'class' => 'badge-info'],
        'cancelled' => ['label' => 'Đã hủy', 'class' => 'badge-danger'],
    ];
    return $map[$status] ?? ['label' => $status, 'class' => 'badge-muted'];
}

function amenity_category_label(string $category): string
{
    $map = [
        'dining'     => 'Ẩm thực & BBQ',
        'transport'  => 'Di chuyển & Tour',
        'experience' => 'Trải nghiệm & Check-in',
        'facility'   => 'Tiện nghi lưu trú',
    ];
    return $map[$category] ?? 'Dịch vụ khác';
}

function available_room_images(): array
{
    return [
        'assets/images/room-single.svg'   => 'Phòng Đơn Nắng Mai',
        'assets/images/room-double.svg'   => 'Phòng Đôi Ban Công Vườn',
        'assets/images/room-twin.svg'     => 'Phòng Hai Giường Nhóm Bạn',
        'assets/images/room-family.svg'   => 'Phòng Gia Đình Sum Vầy',
        'assets/images/room-bungalow.svg' => 'Bungalow Sân Vườn',
        'assets/images/room-vip.svg'      => 'Phòng Gác Mái VIP',
    ];
}

function generate_booking_code(): string
{
    $datePart = date('Ymd');
    $randPart = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
    return 'HSTV-' . $datePart . '-' . $randPart;
}

function normalize_phone(string $phone): string
{
    return preg_replace('/[^0-9+]/', '', trim($phone)) ?? '';
}

function is_valid_phone(string $phone): bool
{
    $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
    return strlen($digits) >= 9 && strlen($digits) <= 12;
}

function amenity_icon_svg(string $icon): string
{
    $icons = [
        'utensils' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 3v7a3 3 0 0 0 6 0V3"/><path d="M7 3v18"/><path d="M16 3v18"/><path d="M16 3c2.5 0 4 2.2 4 5.5S18.5 14 16 14"/></svg>',
        'flame'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c2.5 3 5 5.5 5 9a5 5 0 1 1-10 0c0-2.5 1.5-4.7 3-6.5.2 1.8 1.2 2.8 2 3.2.2-2.2.7-4.1 0-5.7z"/></svg>',
        'bike'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M6 17l4-8h4l4 8"/><path d="M10 9l-2-3h3"/><path d="M14 9l1-3h2"/></svg>',
        'car'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/></svg>',
        'camera'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h4l2-2h4l2 2h4v12H4z"/><circle cx="12" cy="13" r="3.5"/></svg>',
        'wifi'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5a10 10 0 0 1 14 0"/><path d="M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19" r="1"/></svg>',
        'clock'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'sparkles' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></svg>',
    ];
    return $icons[$icon] ?? $icons['sparkles'];
}

function render_view(string $viewName, array $data = [], string $layout = 'public'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = dirname(__DIR__) . '/views/' . $viewName . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(404);
        echo 'Không tìm thấy giao diện: ' . e($viewName);
        exit;
    }

    if ($layout === 'admin') {
        $contentView = $viewFile;
        require dirname(__DIR__) . '/views/layouts/admin_layout.php';
        return;
    }

    if ($layout === 'none') {
        require $viewFile;
        return;
    }

    require dirname(__DIR__) . '/views/layouts/header.php';
    require $viewFile;
    require dirname(__DIR__) . '/views/layouts/footer.php';
}
