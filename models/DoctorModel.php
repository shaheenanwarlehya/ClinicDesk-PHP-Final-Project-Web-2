<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class DoctorModel extends BaseModel
{

    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, s.name as specialization_name
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE d.user_id = ? LIMIT 1";

        return $this->fetchOne($sql, 'i', [$userId]);
    }

    public function findByIdWithUser(int $id): ?array
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.avatar
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                WHERE d.id = ? LIMIT 1";

        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function getAll(): array
    {
        $sql = "SELECT d.id, d.user_id, u.name, s.name as specialization, d.consultation_fee, d.available_days
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE u.is_active = 1
                ORDER BY u.name";

        return $this->fetchAll($sql);
    }

    public function getAllPaginated(int $page): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT d.*, u.name, u.email, s.name as specialization_name
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                ORDER BY u.name LIMIT ? OFFSET ?";

        return $this->fetchAll($sql, 'ii', [$perPage, $offset]);
    }

    public function countAll(): int
    {
        $row = $this->fetchOne("SELECT COUNT(*) as cnt FROM doctors");
        return (int)($row['cnt'] ?? 0);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO doctors (user_id, specialization_id, bio, consultation_fee, available_days) VALUES (?, ?, ?, ?, ?)";

        $this->execute($sql, 'iisds', [
            (int)$data['user_id'],
            (int)$data['specialization_id'],
            !empty($data['bio']) ? trim($data['bio']) : '',
            (float)($data['consultation_fee'] ?? 0),
            trim($data['available_days'])
        ]);

        return $this->lastInsertId();
    }

    public function update(int $doctorId, array $data): bool
    {
        $sql = "UPDATE doctors SET specialization_id = ?, bio = ?, consultation_fee = ?, available_days = ? WHERE id = ?";

        return (bool)$this->execute($sql, 'isdsi', [
            (int)$data['specialization_id'],
            !empty($data['bio']) ? trim($data['bio']) : '',
            (float)($data['consultation_fee'] ?? 0),
            trim($data['available_days']),
            $doctorId
        ]);
    }

    public function getAvailableDays(int $doctorId): array
    {
        $row = $this->fetchOne("SELECT available_days FROM doctors WHERE id = ? LIMIT 1", 'i', [$doctorId]);
        return !empty($row['available_days']) ? explode(',', $row['available_days']) : [];
    }
}
