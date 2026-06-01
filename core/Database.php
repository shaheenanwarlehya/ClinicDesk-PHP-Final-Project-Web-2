<?php

declare(strict_types=1);

class Database
{
    private static ?Database $instance = null;
    private mysqli $conn;

    private function __construct()
    {

        require_once __DIR__ . '/../config/config.php';

        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_errno) {
            error_log('Database connection failed: ' . $this->conn->connect_error);
            throw new RuntimeException('Database connection failed. Please try again later.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function query(string $sql, string $types = '', array $params = []): mixed
    {

        $cleanSql = trim($sql);

        $stmt = $this->conn->prepare($cleanSql);
        if (!$stmt) {
            error_log('Query preparation failed: ' . $this->conn->error . ' | SQL: ' . $cleanSql);
            throw new RuntimeException('A database error occurred. Please try again later.');
        }

        if ($types && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            error_log('Query execution failed: ' . $stmt->error . ' | SQL: ' . $cleanSql);
            throw new RuntimeException('A database error occurred. Please try again later.');
        }

        if (preg_match('/^\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)/i', $cleanSql)) {
            $result = $stmt->get_result();
            $stmt->close();
            return $result;
        }

        $stmt->close();
        return true;
    }

    public function lastInsertId(): int
    {
        return (int)$this->conn->insert_id;
    }

    private function __clone() {}

    public function __wakeup()
    {
        throw new RuntimeException("Cannot unserialize a singleton configuration instance.");
    }
}
