<?php
/**
 * Model quản lý phòng lưu trú (bảng rooms).
 */

class RoomModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM rooms ORDER BY is_featured DESC, price_per_night ASC, id ASC');
        return $stmt->fetchAll();
    }

    public function getFeatured(int $limit = 4): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM rooms
             WHERE is_featured = 1 AND status != :maint
             ORDER BY id ASC
             LIMIT :lim'
        );
        $stmt->bindValue(':maint', 'maintenance', PDO::PARAM_STR);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function codeExists(string $roomCode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM rooms WHERE room_code = :code AND id != :id');
            $stmt->execute([':code' => $roomCode, ':id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM rooms WHERE room_code = :code');
            $stmt->execute([':code' => $roomCode]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function search(array $filters): array
    {
        $sql = 'SELECT r.* FROM rooms r WHERE 1=1';
        $params = [];

        if (!empty($filters['room_type'])) {
            $sql .= ' AND r.room_type = :room_type';
            $params[':room_type'] = $filters['room_type'];
        }

        if (!empty($filters['guests']) && (int) $filters['guests'] > 0) {
            $sql .= ' AND r.max_guests >= :guests';
            $params[':guests'] = (int) $filters['guests'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && (int) $filters['min_price'] > 0) {
            $sql .= ' AND r.price_per_night >= :min_price';
            $params[':min_price'] = (int) $filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && (int) $filters['max_price'] > 0) {
            $sql .= ' AND r.price_per_night <= :max_price';
            $params[':max_price'] = (int) $filters['max_price'];
        }

        if (!empty($filters['keyword'])) {
            $sql .= ' AND (r.name LIKE :kw1 OR r.room_code LIKE :kw2 OR r.short_description LIKE :kw3 OR r.amenities_text LIKE :kw4)';
            $kw = '%' . trim($filters['keyword']) . '%';
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
            $params[':kw4'] = $kw;
        }

        if (!empty($filters['check_in']) && !empty($filters['check_out'])) {
            $sql .= " AND r.status != 'maintenance'";
            $sql .= " AND NOT EXISTS (
                SELECT 1 FROM bookings b
                WHERE b.room_id = r.id
                  AND b.status IN ('pending', 'confirmed')
                  AND b.check_in < :check_out
                  AND b.check_out > :check_in
            )";
            $params[':check_in'] = $filters['check_in'];
            $params[':check_out'] = $filters['check_out'];
        }

        $sort = $filters['sort'] ?? 'featured';
        if ($sort === 'price_asc') {
            $sql .= ' ORDER BY r.price_per_night ASC, r.id ASC';
        } elseif ($sort === 'price_desc') {
            $sql .= ' ORDER BY r.price_per_night DESC, r.id ASC';
        } elseif ($sort === 'guests_desc') {
            $sql .= ' ORDER BY r.max_guests DESC, r.price_per_night ASC';
        } else {
            $sql .= ' ORDER BY r.is_featured DESC, r.price_per_night ASC, r.id ASC';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function isAvailableForDates(int $roomId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        $room = $this->findById($roomId);
        if (!$room || $room['status'] === 'maintenance') {
            return false;
        }

        $sql = "SELECT COUNT(*) FROM bookings
                WHERE room_id = :room_id
                  AND status IN ('pending', 'confirmed')
                  AND check_in < :check_out
                  AND check_out > :check_in";
        $params = [
            ':room_id'   => $roomId,
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut,
        ];

        if ($excludeBookingId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params[':exclude_id'] = $excludeBookingId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function getUpcomingBookedRanges(int $roomId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT check_in, check_out, status
             FROM bookings
             WHERE room_id = :room_id
               AND status IN ('pending', 'confirmed')
               AND check_out >= CURDATE()
             ORDER BY check_in ASC
             LIMIT 10"
        );
        $stmt->execute([':room_id' => $roomId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO rooms (
                room_code, name, room_type, price_per_night, area_sqm, max_guests,
                bed_info, amenities_text, short_description, description, image_path, status, is_featured
             ) VALUES (
                :room_code, :name, :room_type, :price_per_night, :area_sqm, :max_guests,
                :bed_info, :amenities_text, :short_description, :description, :image_path, :status, :is_featured
             )'
        );
        $stmt->execute([
            ':room_code'         => $data['room_code'],
            ':name'              => $data['name'],
            ':room_type'         => $data['room_type'],
            ':price_per_night'   => (int) $data['price_per_night'],
            ':area_sqm'          => (int) $data['area_sqm'],
            ':max_guests'        => (int) $data['max_guests'],
            ':bed_info'          => $data['bed_info'],
            ':amenities_text'    => $data['amenities_text'],
            ':short_description' => $data['short_description'],
            ':description'       => $data['description'],
            ':image_path'        => $data['image_path'],
            ':status'            => $data['status'],
            ':is_featured'       => !empty($data['is_featured']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE rooms SET
                room_code = :room_code,
                name = :name,
                room_type = :room_type,
                price_per_night = :price_per_night,
                area_sqm = :area_sqm,
                max_guests = :max_guests,
                bed_info = :bed_info,
                amenities_text = :amenities_text,
                short_description = :short_description,
                description = :description,
                image_path = :image_path,
                status = :status,
                is_featured = :is_featured
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id'                => $id,
            ':room_code'         => $data['room_code'],
            ':name'              => $data['name'],
            ':room_type'         => $data['room_type'],
            ':price_per_night'   => (int) $data['price_per_night'],
            ':area_sqm'          => (int) $data['area_sqm'],
            ':max_guests'        => (int) $data['max_guests'],
            ':bed_info'          => $data['bed_info'],
            ':amenities_text'    => $data['amenities_text'],
            ':short_description' => $data['short_description'],
            ':description'       => $data['description'],
            ':image_path'        => $data['image_path'],
            ':status'            => $data['status'],
            ':is_featured'       => !empty($data['is_featured']) ? 1 : 0,
        ]);
    }

    public function delete(int $id): array
    {
        $checkStmt = $this->pdo->prepare('SELECT COUNT(*) FROM bookings WHERE room_id = :id');
        $checkStmt->execute([':id' => $id]);
        if ((int) $checkStmt->fetchColumn() > 0) {
            return [
                'ok'      => false,
                'message' => 'Không thể xóa phòng này vì đã có lịch sử đơn đặt phòng. Bạn có thể chuyển trạng thái phòng sang "Đang bảo trì".',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM rooms WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['ok' => true, 'message' => 'Đã xóa phòng thành công.'];
    }
}
