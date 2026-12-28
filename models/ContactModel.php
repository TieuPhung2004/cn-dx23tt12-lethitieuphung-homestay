<?php
/**
 * Model quản lý liên hệ và góp ý từ khách hàng (bảng contacts).
 */

class ContactModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO contacts (full_name, phone, email, subject, message, status)
             VALUES (:full_name, :phone, :email, :subject, :message, :status)'
        );
        $stmt->execute([
            ':full_name' => trim((string) $data['full_name']),
            ':phone'     => trim((string) $data['phone']),
            ':email'     => trim((string) ($data['email'] ?? '')),
            ':subject'   => trim((string) $data['subject']),
            ':message'   => trim((string) $data['message']),
            ':status'    => 'new',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM contacts ORDER BY status ASC, created_at DESC, id DESC');
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['new', 'replied'], true)) {
            return false;
        }
        $stmt = $this->pdo->prepare('UPDATE contacts SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
