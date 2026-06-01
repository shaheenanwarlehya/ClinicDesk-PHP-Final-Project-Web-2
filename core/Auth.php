<?php

declare(strict_types=1);

class Auth
{

    private static function initSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $user): void
    {
        self::initSession();

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'          => (int)$user['id'],
            'name'        => trim($user['name']),
            'role'        => trim($user['role']),
            'first_login' => (int)($user['first_login'] ?? 0),
        ];

        $_SESSION['auth_fingerprint'] = md5(
            ($_SERVER['HTTP_USER_AGENT'] ?? '') .
                ($_SERVER['REMOTE_ADDR'] ?? '')
        );
    }

    public static function logout(): void
    {
        self::initSession();

        $_SESSION = [];
        session_unset();
        session_destroy();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        if (function_exists('redirect')) {
            redirect(BASE_URL . '?page=login');
        }

        header('Location: ' . BASE_URL . '?page=login');
        exit;
    }

    public static function check(): bool
    {
        self::initSession();

        if (!isset($_SESSION['user'])) {
            return false;
        }

        $currentFingerprint = md5(
            ($_SERVER['HTTP_USER_AGENT'] ?? '') .
                ($_SERVER['REMOTE_ADDR'] ?? '')
        );

        if (!isset($_SESSION['auth_fingerprint']) || !hash_equals($_SESSION['auth_fingerprint'], $currentFingerprint)) {
            self::logout();
            return false;
        }

        return true;
    }

    public static function currentUser(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    public static function role(): string
    {
        return self::check() ? ($_SESSION['user']['role'] ?? '') : '';
    }

    public static function requireRole(string ...$roles): void
    {
        if (!self::check()) {
            if (function_exists('redirect')) {
                redirect(BASE_URL . '?page=login');
            }
            header('Location: ' . BASE_URL . '?page=login');
            exit;
        }

        if (!empty($roles) && !in_array(self::role(), $roles, true)) {
            if (function_exists('redirect')) {
                redirect(BASE_URL . '?page=403');
            }
            header('Location: ' . BASE_URL . '?page=403');
            exit;
        }

        if (isset($_SESSION['user']['first_login']) && $_SESSION['user']['first_login'] === 1) {
            $page = $_GET['page'] ?? '';
            $action = $_GET['action'] ?? '';
            if ($page !== 'first_login' && $action !== 'logout') {
                if (function_exists('redirect')) {
                    redirect(BASE_URL . '?page=first_login');
                }
                header('Location: ' . BASE_URL . '?page=first_login');
                exit;
            }
        }
    }
}
