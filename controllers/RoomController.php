<?php
/**
 * Controller Danh sách phòng, Tìm kiếm/Lọc phòng và Chi tiết phòng.
 */

require_once dirname(__DIR__) . '/models/RoomModel.php';
require_once dirname(__DIR__) . '/models/ReviewModel.php';
require_once dirname(__DIR__) . '/models/AmenityModel.php';

class RoomController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index(): void
    {
        $roomModel = new RoomModel($this->pdo);

        $filters = [
            'room_type' => trim((string) ($_GET['room_type'] ?? '')),
            'guests'    => trim((string) ($_GET['guests'] ?? '')),
            'min_price' => trim((string) ($_GET['min_price'] ?? '')),
            'max_price' => trim((string) ($_GET['max_price'] ?? '')),
            'check_in'  => trim((string) ($_GET['check_in'] ?? '')),
            'check_out' => trim((string) ($_GET['check_out'] ?? '')),
            'keyword'   => trim((string) ($_GET['keyword'] ?? '')),
            'sort'      => trim((string) ($_GET['sort'] ?? 'featured')),
        ];

        $dateError = '';
        $dateFilterApplied = false;
        $nightsPreview = 0;

        if ($filters['check_in'] !== '' || $filters['check_out'] !== '') {
            if ($filters['check_in'] === '' || $filters['check_out'] === '') {
                $dateError = 'Vui lòng chọn đầy đủ cả ngày nhận phòng và ngày trả phòng để lọc phòng trống.';
                $filters['check_in'] = '';
                $filters['check_out'] = '';
            } else {
                try {
                    $calc = tinhTienPhong($filters['check_in'], $filters['check_out'], 1);
                    $nightsPreview = (int) $calc['soDem'];
                    $dateFilterApplied = true;
                } catch (InvalidArgumentException $e) {
                    $dateError = $e->getMessage();
                    $filters['check_in'] = '';
                    $filters['check_out'] = '';
                }
            }
        }

        $rooms = $roomModel->search($filters);

        render_view('rooms', [
            'pageTitle'         => 'Danh sách phòng - ' . APP_NAME,
            'activeNav'         => 'rooms',
            'rooms'             => $rooms,
            'filters'           => $filters,
            'dateError'         => $dateError,
            'dateFilterApplied' => $dateFilterApplied,
            'nightsPreview'     => $nightsPreview,
        ]);
    }

    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $roomModel = new RoomModel($this->pdo);
        $reviewModel = new ReviewModel($this->pdo);
        $amenityModel = new AmenityModel($this->pdo);

        $room = $roomModel->findById($id);
        if (!$room) {
            set_flash('error', 'Không tìm thấy phòng bạn yêu cầu.');
            redirect_to(url_page('rooms'));
        }

        $bookedRanges = $roomModel->getUpcomingBookedRanges($id);
        $reviews = $reviewModel->getByRoom($id);
        $amenities = $amenityModel->getActive();
        $otherRooms = array_values(array_filter(
            $roomModel->getAll(),
            static function (array $item) use ($id): bool {
                return (int) $item['id'] !== $id;
            }
        ));
        $otherRooms = array_slice($otherRooms, 0, 3);

        render_view('room_detail', [
            'pageTitle'    => $room['name'] . ' - ' . APP_NAME,
            'activeNav'    => 'rooms',
            'room'         => $room,
            'bookedRanges' => $bookedRanges,
            'reviews'      => $reviews,
            'amenities'    => array_slice($amenities, 0, 4),
            'otherRooms'   => $otherRooms,
            'prefillIn'    => trim((string) ($_GET['check_in'] ?? '')),
            'prefillOut'   => trim((string) ($_GET['check_out'] ?? '')),
            'prefillGuest' => (int) ($_GET['guests'] ?? 0),
        ]);
    }
}
