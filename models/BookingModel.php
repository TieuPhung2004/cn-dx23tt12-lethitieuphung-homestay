<?php
/**
 * Model quản lý đơn đặt phòng trực tuyến (bảng bookings).
 * Sử dụng trực tiếp tinhTienPhong() từ scr/tien_phong.php để tính số đêm và tổng tiền.
 */

class BookingModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(array $data): array
    {
        $roomId = (int) ($data['room_id'] ?? 0);
        $checkIn = trim((string) ($data['check_in'] ?? ''));
        $checkOut = trim((string) ($data['check_out'] ?? ''));
        $guestsCount = (int) ($data['guests_count'] ?? 1);

        $roomStmt = $this->pdo->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
        $roomStmt->execute([':id' => $roomId]);
        $room = $roomStmt->fetch();

        if (!$room) {
            throw new InvalidArgumentException('Phòng bạn chọn không tồn tại.');
        }

        if ($room['status'] === 'maintenance') {
            throw new InvalidArgumentException('Phòng này hiện đang bảo trì, vui lòng chọn phòng khác.');
        }

        if ($guestsCount < 1 || $guestsCount > (int) $room['max_guests']) {
            throw new InvalidArgumentException(
                'Số lượng khách phải từ 1 đến ' . (int) $room['max_guests'] . ' người cho phòng này.'
            );
        }

        // Gọi trực tiếp hàm tinhTienPhong từ scr/tien_phong.php để đảm bảo nhất quán nghiệp vụ
        $pricing = tinhTienPhong($checkIn, $checkOut, (int) $room['price_per_night']);

        $today = date('Y-m-d');
        if ($checkIn < $today) {
            throw new InvalidArgumentException('Ngày nhận phòng không được nhỏ hơn ngày hôm nay.');
        }

        $this->pdo->beginTransaction();
        try {
            // Khóa kiểm tra trùng lịch đặt phòng trong cùng khoảng ngày
            $overlapStmt = $this->pdo->prepare(
                "SELECT id, booking_code, check_in, check_out
                 FROM bookings
                 WHERE room_id = :room_id
                   AND status IN ('pending', 'confirmed')
                   AND check_in < :check_out
                   AND check_out > :check_in
                 LIMIT 1
                 FOR UPDATE"
            );
            $overlapStmt->execute([
                ':room_id'   => $roomId,
                ':check_in'  => $checkIn,
                ':check_out' => $checkOut,
            ]);
            $conflict = $overlapStmt->fetch();
            if ($conflict) {
                $this->pdo->rollBack();
                throw new RuntimeException(
                    'Rất tiếc, phòng "' . $room['name'] . '" đã có lịch đặt từ '
                    . format_date_vn($conflict['check_in']) . ' đến ' . format_date_vn($conflict['check_out'])
                    . '. Vui lòng chọn ngày khác hoặc phòng khác.'
                );
            }

            // Sinh mã đặt phòng duy nhất HSTV-YYYYMMDD-XXXX
            $bookingCode = $this->generateUniqueCode();

            $insertStmt = $this->pdo->prepare(
                'INSERT INTO bookings (
                    booking_code, room_id, customer_name, customer_phone, customer_email,
                    check_in, check_out, guests_count, nights, total_price, notes, status
                 ) VALUES (
                    :booking_code, :room_id, :customer_name, :customer_phone, :customer_email,
                    :check_in, :check_out, :guests_count, :nights, :total_price, :notes, :status
                 )'
            );
            $insertStmt->execute([
                ':booking_code'   => $bookingCode,
                ':room_id'        => $roomId,
                ':customer_name'  => trim((string) $data['customer_name']),
                ':customer_phone' => trim((string) $data['customer_phone']),
                ':customer_email' => trim((string) ($data['customer_email'] ?? '')),
                ':check_in'       => $checkIn,
                ':check_out'      => $checkOut,
                ':guests_count'   => $guestsCount,
                ':nights'         => (int) $pricing['soDem'],
                ':total_price'    => (int) $pricing['tongTien'],
                ':notes'          => trim((string) ($data['notes'] ?? '')),
                ':status'         => 'pending',
            ]);

            $this->pdo->commit();
            return $this->findByCode($bookingCode);
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function generateUniqueCode(): string
    {
        for ($i = 0; $i < 10; $i++) {
            $code = generate_booking_code();
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM bookings WHERE booking_code = :code');
            $stmt->execute([':code' => $code]);
            if ((int) $stmt->fetchColumn() === 0) {
                return $code;
            }
        }
        return 'HSTV-' . date('YmdHis');
    }

    public function findByCode(string $bookingCode): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.*, r.name AS room_name, r.room_code, r.room_type, r.price_per_night, r.image_path, r.bed_info
             FROM bookings b
             INNER JOIN rooms r ON r.id = b.room_id
             WHERE b.booking_code = :code
             LIMIT 1'
        );
        $stmt->execute([':code' => strtoupper(trim($bookingCode))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function lookup(string $query): array
    {
        $q = trim($query);
        if ($q === '') {
            return [];
        }

        $normalizedDigits = preg_replace('/[^0-9]/', '', $q) ?? '';
        $sql = 'SELECT b.*, r.name AS room_name, r.room_code, r.room_type, r.price_per_night, r.image_path
                FROM bookings b
                INNER JOIN rooms r ON r.id = b.room_id
                WHERE UPPER(b.booking_code) = :exact_code';
        $params = [':exact_code' => strtoupper($q)];

        if (strlen($normalizedDigits) >= 8) {
            $sql .= " OR REPLACE(REPLACE(REPLACE(b.customer_phone, ' ', ''), '-', ''), '.', '') = :phone";
            $params[':phone'] = $normalizedDigits;
        }

        $sql .= ' ORDER BY b.created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAll(?string $statusFilter = null): array
    {
        $sql = 'SELECT b.*, r.name AS room_name, r.room_code, r.room_type
                FROM bookings b
                INNER JOIN rooms r ON r.id = b.room_id';
        $params = [];

        if ($statusFilter && in_array($statusFilter, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $sql .= ' WHERE b.status = :status';
            $params[':status'] = $statusFilter;
        }

        $sql .= ' ORDER BY b.created_at DESC, b.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getRecent(int $limit = 6): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.*, r.name AS room_name, r.room_code
             FROM bookings b
             INNER JOIN rooms r ON r.id = b.room_id
             ORDER BY b.created_at DESC, b.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $newStatus): bool
    {
        if (!in_array($newStatus, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            return false;
        }
        $stmt = $this->pdo->prepare('UPDATE bookings SET status = :status WHERE id = :id');
        return $stmt->execute([
            ':status' => $newStatus,
            ':id'     => $id,
        ]);
    }

    public function getDashboardStats(): array
    {
        $roomStats = $this->pdo->query(
            "SELECT
                COUNT(*) AS total_rooms,
                SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) AS available_rooms,
                SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) AS occupied_rooms,
                SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) AS maintenance_rooms
             FROM rooms"
        )->fetch();

        $bookingStats = $this->pdo->query(
            "SELECT
                COUNT(*) AS total_bookings,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_bookings,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_bookings,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_bookings,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_bookings,
                COALESCE(SUM(CASE WHEN status IN ('pending', 'confirmed', 'completed') THEN total_price ELSE 0 END), 0) AS expected_revenue,
                COALESCE(SUM(CASE WHEN status IN ('confirmed', 'completed') THEN total_price ELSE 0 END), 0) AS confirmed_revenue
             FROM bookings"
        )->fetch();

        $newContacts = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM contacts WHERE status = 'new'"
        )->fetchColumn();

        return [
            'total_rooms'        => (int) ($roomStats['total_rooms'] ?? 0),
            'available_rooms'    => (int) ($roomStats['available_rooms'] ?? 0),
            'occupied_rooms'     => (int) ($roomStats['occupied_rooms'] ?? 0),
            'maintenance_rooms'  => (int) ($roomStats['maintenance_rooms'] ?? 0),
            'total_bookings'     => (int) ($bookingStats['total_bookings'] ?? 0),
            'pending_bookings'   => (int) ($bookingStats['pending_bookings'] ?? 0),
            'confirmed_bookings' => (int) ($bookingStats['confirmed_bookings'] ?? 0),
            'completed_bookings' => (int) ($bookingStats['completed_bookings'] ?? 0),
            'cancelled_bookings' => (int) ($bookingStats['cancelled_bookings'] ?? 0),
            'expected_revenue'   => (int) ($bookingStats['expected_revenue'] ?? 0),
            'confirmed_revenue'  => (int) ($bookingStats['confirmed_revenue'] ?? 0),
            'new_contacts'       => $newContacts,
        ];
    }
}
