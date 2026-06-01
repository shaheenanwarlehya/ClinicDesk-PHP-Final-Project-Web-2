<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Database.php';

abstract class BaseModel
{

    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    protected function execute(string $sql, string $types = '', array $params = []): mixed
    {
        return $this->db->query($sql, $types, $params);
    }

    protected function fetchAll(string $sql, string $types = '', array $params = []): array
    {
        $result = $this->execute($sql, $types, $params);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    protected function fetchOne(string $sql, string $types = '', array $params = []): ?array
    {
        $result = $this->execute($sql, $types, $params);
        return ($result && $row = $result->fetch_assoc()) ? $row : null;
    }

    protected function lastInsertId(): int
    {
        return $this->db->lastInsertId();
    }
}
