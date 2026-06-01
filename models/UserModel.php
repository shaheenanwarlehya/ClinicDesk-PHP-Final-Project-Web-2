<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class UserModel extends BaseModel
{

    public function findById(int $id): ?array
    {
        $sql = "SELECT id, name, email, role, phone, avatar, is_active, created_at FROM users WHERE id = ? LIMIT 1";
        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($email)]);
    }

    public function findByPhone(string $phone): ?array
    {
        $sql = "SELECT * FROM users WHERE phone = ? LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($phone)]);
    }

    public function findPendingByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM pending_registrations WHERE email = ? AND status = 'pending' LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($email)]);
    }

    public function findPendingByPhone(string $phone): ?array
    {
        $sql = "SELECT * FROM pending_registrations WHERE phone = ? AND status = 'pending' LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($phone)]);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)";
        $this->execute($sql, 'sssss', [
            trim($data['name']),
            trim($data['email']),
            $data['password'],
            trim($data['role']),
            !empty($data['phone']) ? trim($data['phone']) : null
        ]);

        return $this->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users SET name = ?, phone = ?, avatar = ? WHERE id = ?";
        return (bool)$this->execute($sql, 'sssi', [
            trim($data['name']),
            !empty($data['phone']) ? trim($data['phone']) : null,
            !empty($data['avatar']) ? trim($data['avatar']) : null,
            $id
        ]);
    }

    public function updatePassword(int $id, string $newHash): bool
    {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        return (bool)$this->execute($sql, 'si', [$newHash, $id]);
    }

    public function updatePasswordAndFirstLogin(int $id, string $newHash): bool
    {
        $sql = "UPDATE users SET password = ?, first_login = 0 WHERE id = ?";
        return (bool)$this->execute($sql, 'si', [$newHash, $id]);
    }

    public function toggleActive(int $id): bool
    {
        $sql = "UPDATE users SET is_active = NOT is_active WHERE id = ?";
        return (bool)$this->execute($sql, 'i', [$id]);
    }

    public function getAllPaginated(int $page, string $role = '', string $search = ''): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($role)) {
            $conditions[] = "role = ?";
            $params[] = trim($role);
            $types .= 's';
        }

        if (!empty($search)) {
            $conditions[] = "(name LIKE ? OR email LIKE ?)";
            $searchParam = "%" . trim($search) . "%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= 'ss';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT id, name, email, role, phone, avatar, is_active, created_at
                FROM users $where
                ORDER BY created_at DESC LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;
        $types .= 'ii';

        return $this->fetchAll($sql, $types, $params);
    }

    public function countAll(string $role = '', string $search = ''): int
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($role)) {
            $conditions[] = "role = ?";
            $params[] = trim($role);
            $types .= 's';
        }

        if (!empty($search)) {
            $conditions[] = "(name LIKE ? OR email LIKE ?)";
            $searchParam = "%" . trim($search) . "%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= 'ss';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT COUNT(*) as cnt FROM users $where";
        $row = $this->fetchOne($sql, $types, $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function getRoleStats(): array
    {
        $sql = "SELECT role, COUNT(*) as total FROM users GROUP BY role";
        return $this->fetchAll($sql);
    }

    public function getPendingRequestsCount(): int
    {
        $sql = "SELECT COUNT(*) as cnt FROM pending_registrations WHERE status = 'pending'";
        $row = $this->fetchOne($sql);
        return (int)($row['cnt'] ?? 0);
    }

    public function createPendingRegistration(string $name, string $email, string $phone, string $reason): bool
    {
        $sql = "INSERT INTO pending_registrations (name, email, phone, reason, status) VALUES (?, ?, ?, ?, 'pending')";
        return (bool)$this->execute($sql, 'ssss', [
            trim($name),
            trim($email),
            trim($phone),
            trim($reason)
        ]);
    }

    public function getAllPendingRegistrations(): array
    {
        $sql = "SELECT * FROM pending_registrations ORDER BY created_at DESC";
        return $this->fetchAll($sql);
    }

    public function findPendingById(int $id): ?array
    {
        $sql = "SELECT * FROM pending_registrations WHERE id = ? LIMIT 1";
        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function createPasswordResetToken(int $userId, string $code): bool
    {
        $this->clearPasswordResetTokens($userId);
        $sql = "INSERT INTO password_resets (user_id, reset_code, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))";
        return (bool)$this->execute($sql, 'is', [$userId, $code]);
    }

    public function verifyPasswordResetToken(string $identifier, string $code): ?array
    {
        $sql = "SELECT r.*, u.email, u.phone FROM password_resets r JOIN users u ON r.user_id = u.id WHERE (u.email = ? OR u.phone = ?) AND r.reset_code = ? AND r.expires_at > NOW() LIMIT 1";
        return $this->fetchOne($sql, 'sss', [$identifier, $identifier, $code]);
    }

    public function clearPasswordResetTokens(int $userId): bool
    {
        $sql = "DELETE FROM password_resets WHERE user_id = ?";
        return (bool)$this->execute($sql, 'i', [$userId]);
    }
    public function approvePendingRegistration(int $id): bool
    {
        $sql = "UPDATE pending_registrations SET status = 'approved' WHERE id = ?";
        return (bool)$this->execute($sql, 'i', [$id]);
    }

    public function rejectPendingRegistration(int $id): bool
    {
        $sql = "UPDATE pending_registrations SET status = 'rejected' WHERE id = ?";
        return (bool)$this->execute($sql, 'i', [$id]);
    }

    public function findByApiToken(string $token): ?array
    {
        $sql = "SELECT * FROM users WHERE api_token = ? AND is_active = 1 LIMIT 1";
        return $this->fetchOne($sql, 's', [trim($token)]);
    }
}
