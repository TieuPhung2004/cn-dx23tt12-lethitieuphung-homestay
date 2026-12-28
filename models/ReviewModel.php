<?php
/**
 * Model quản lý đánh giá của khách lưu trú (bảng reviews).
 */

class ReviewModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getApproved(int $limit = 6): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT rv.*, r.name AS room_name
             FROM reviews rv
             LEFT JOIN rooms r ON r.id = rv.room_id
             WHERE rv.is_approved = 1
             ORDER BY rv.stay_date DESC, rv.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByRoom(int $roomId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM reviews
             WHERE room_id = :room_id AND is_approved = 1
             ORDER BY stay_date DESC, id DESC'
        );
        $stmt->execute([':room_id' => $roomId]);
        return $stmt->fetchAll();
    }

    public function getSummary(): array
    {
        $row = $this->pdo->query(
            'SELECT COUNT(*) AS total_reviews, COALESCE(ROUND(AVG(rating), 1), 5.0) AS avg_rating
             FROM reviews
             WHERE is_approved = 1'
        )->fetch();

        return [
            'total_reviews' => (int) ($row['total_reviews'] ?? 0),
            'avg_rating'    => (float) ($row['avg_rating'] ?? 5.0),
        ];
    }
}
