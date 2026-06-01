<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class SpecializationModel extends BaseModel
{

    public function getAll(): array
    {
        $sql = "SELECT id, name FROM specializations ORDER BY id ASC";
        return $this->fetchAll($sql);
    }

    public function findByName(string $name): ?array
    {
        $sql = "SELECT id, name FROM specializations WHERE name = ? LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($name)]);
    }

    public function create(string $name): int
    {
        $sql = "INSERT INTO specializations (name) VALUES (?)";
        $this->execute($sql, 's', [trim($name)]);

        return $this->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM specializations WHERE id = ?";
        return (bool)$this->execute($sql, 'i', [$id]);
    }

    public function update(int $id, string $name): bool
    {
        $sql = "UPDATE specializations SET name = ? WHERE id = ?";
        return (bool)$this->execute($sql, 'si', [trim($name), $id]);
    }

    public function isSafeToDelete(int $id): bool
    {
        $sql = "SELECT COUNT(*) as cnt FROM doctors WHERE specialization_id = ? LIMIT 1";
        $row = $this->fetchOne($sql, 'i', [$id]);
        return (int)($row['cnt'] ?? 0) === 0;
    }
}
