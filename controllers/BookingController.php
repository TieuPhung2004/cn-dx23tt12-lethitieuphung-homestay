<?php
/**
 * Controller Đặt phòng trực tuyến, Phiếu xác nhận và Tra cứu đơn đặt phòng.
 */

require_once dirname(__DIR__) . '/models/RoomModel.php';
require_once dirname(__DIR__) . '/models/BookingModel.php';

class BookingController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createForm(): void
    {
        $roomModel = new RoomModel($this->pdo);
        $bookingModel = new BookingModel($this->pdo);

        $rooms = $roomModel->getAll();
        $bookableRooms = array_values(array_filter(
            $rooms,
            static function (array $r): bool {
                return $r['status'] !== 'maintenance';
            }
        ));

        $defaultCheckIn = date('Y-m-d', strtotime('+1 day'));
        $defaultCheckOut = date('Y-m-d', strtotime('+2 days'));

        $form = [
            'room_id'        => (int) ($_GET['room_id'] ?? ($bookableRooms[0]['id'] ?? 0)),
            'check_in'       => trim((string) ($_GET['check_in'] ?? $defaultCheckIn)),
            'check_out'      => trim((string) ($_GET['check_out'] ?? $defaultCheckOut)),
            'guests_count'   => (int) ($_GET['guests'] ?? 2),
            'customer_name'  => '',
            'customer_phone' => '',
            'customer_email' => '',
            'notes'          => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Phiên làm việc không hợp lệ (CSRF). Vui lòng thử gửi lại.';
            }

            $form = [
                'room_id'        => (int) ($_POST['room_id'] ?? 0),
                'check_in'       => trim((string) ($_POST['check_in'] ?? '')),
                'check_out'      => trim((string) ($_POST['check_out'] ?? '')),
                'guests_count'   => (int) ($_POST['guests_count'] ?? 1),
                'customer_name'  => trim((string) ($_POST['customer_name'] ?? '')),
                'customer_phone' => trim((string) ($_POST['customer_phone'] ?? '')),
                'customer_email' => trim((string) ($_POST['customer_email'] ?? '')),
                'notes'          => trim((string) ($_POST['notes'] ?? '')),
            ];

            if ($form['room_id'] <= 0) {
                $errors[] = 'Vui lòng chọn phòng muốn đặt.';
            }
            if (mb_strlen($form['customer_name']) < 2) {
                $errors[] = 'Vui lòng nhập họ tên đầy đủ của khách hàng.';
            }
            if (!is_valid_phone($form['customer_phone'])) {
                $errors[] = 'Số điện thoại không hợp lệ (cần từ 9 đến 12 chữ số).';
            }
            if ($form['customer_email'] !== '' && !filter_var($form['customer_email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Địa chỉ email không đúng định dạng.';
            }

            if (empty($errors)) {
                try {
                    $created = $bookingModel->create($form);
                    set_flash('success', 'Gửi yêu cầu đặt phòng thành công! Mã đơn của bạn là ' . $created['booking_code'] . '.');
                    redirect_to(url_page('booking_confirm', ['code' => $created['booking_code']]));
                } catch (Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        $selectedRoom = $roomModel->findById((int) $form['room_id']);
        $upcomingBooked = $selectedRoom ? $roomModel->getUpcomingBookedRanges((int) $selectedRoom['id']) : [];

        render_view('booking', [
            'pageTitle'      => 'Đặt phòng trực tuyến - ' . APP_NAME,
            'activeNav'      => 'booking',
            'rooms'          => $bookableRooms,
            'form'           => $form,
            'errors'         => $errors,
            'selectedRoom'   => $selectedRoom,
            'upcomingBooked' => $upcomingBooked,
        ]);
    }

    public function confirm(): void
    {
        $code = trim((string) ($_GET['code'] ?? ''));
        $bookingModel = new BookingModel($this->pdo);
        $booking = $code !== '' ? $bookingModel->findByCode($code) : null;

        if (!$booking) {
            set_flash('error', 'Không tìm thấy phiếu đặt phòng với mã đã cung cấp.');
            redirect_to(url_page('lookup'));
        }

        render_view('booking_confirm', [
            'pageTitle' => 'Phiếu xác nhận ' . $booking['booking_code'] . ' - ' . APP_NAME,
            'activeNav' => 'booking',
            'booking'   => $booking,
        ]);
    }

    public function lookup(): void
    {
        $query = trim((string) ($_GET['q'] ?? ''));
        $bookingModel = new BookingModel($this->pdo);
        $results = [];
        $searched = false;

        if ($query !== '') {
            $searched = true;
            $results = $bookingModel->lookup($query);
        }

        render_view('lookup', [
            'pageTitle' => 'Tra cứu đặt phòng - ' . APP_NAME,
            'activeNav' => 'lookup',
            'query'     => $query,
            'results'   => $results,
            'searched'  => $searched,
        ]);
    }
}
