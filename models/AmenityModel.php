<?php
/**
 * Model quản lý tiện ích & dịch vụ Homestay (bảng amenities).
 */

class AmenityModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getActive(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM amenities WHERE is_active = 1 ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM amenities ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM amenities WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO amenities (name, category, icon, price_label, description, is_active)
             VALUES (:name, :category, :icon, :price_label, :description, :is_active)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':category'    => $data['category'],
            ':icon'        => $data['icon'],
            ':price_label' => $data['price_label'],
            ':description' => $data['description'],
            ':is_active'   => !empty($data['is_active']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE amenities SET
                name = :name,
                category = :category,
                icon = :icon,
                price_label = :price_label,
                description = :description,
                is_active = :is_active
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id'          => $id,
            ':name'        => $data['name'],
            ':category'    => $data['category'],
            ':icon'        => $data['icon'],
            ':price_label' => $data['price_label'],
            ':description' => $data['description'],
            ':is_active'   => !empty($data['is_active']) ? 1 : 0,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM amenities WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
