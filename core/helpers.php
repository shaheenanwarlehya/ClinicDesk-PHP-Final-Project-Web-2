<?php

declare(strict_types=1);

if (!function_exists('ensure_session_active')) {
    function ensure_session_active(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        if (!headers_sent()) {
            header('Location: ' . $url);
        } else {

            echo '<script>window.location.href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '";</script>';
            echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" /></noscript>';
        }
        exit;
    }
}

if (!function_exists('sanitize')) {
    function sanitize(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatDate')) {
    function formatDate(?string $date, string $format = 'Y-m-d'): string
    {
        if (empty($date)) {
            return 'N/A';
        }
        $timestamp = strtotime($date);
        return $timestamp !== false ? date($format, $timestamp) : 'N/A';
    }
}

if (!function_exists('formatTime')) {
    function formatTime(?string $time, string $format = 'H:i'): string
    {
        if (empty($time)) {
            return 'N/A';
        }
        $timestamp = strtotime($time);
        return $timestamp !== false ? date($format, $timestamp) : 'N/A';
    }
}

if (!function_exists('flash')) {
    function flash(string $key, string $message, string $type = 'info'): void
    {
        ensure_session_active();
        $_SESSION['flash'][$key] = [
            'message' => $message,
            'type'    => $type
        ];
    }
}

if (!function_exists('getFlash')) {
    function getFlash(string $key): ?array
    {
        ensure_session_active();
        if (isset($_SESSION['flash'][$key])) {
            $flash = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $flash;
        }
        return null;
    }
}

if (!function_exists('render_flash_alerts')) {
    function render_flash_alerts(string $key = 'error'): void
    {
        $flash = getFlash($key);
        if ($flash) {
            $type = $flash['type'] ?? 'info';

            $icon = $type === 'danger' ? 'ban' : ($type === 'success' ? 'check' : ($type === 'warning' ? 'exclamation-triangle' : 'info'));

            echo '<div class="alert alert-' . htmlspecialchars($type, ENT_QUOTES, 'UTF-8') . ' alert-dismissible shadow-sm fade show" role="alert">
                    <h5><i class="icon fas fa-' . $icon . ' mr-2"></i> System Alert</h5>
                    ' . htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') . '
                    <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
        }
    }
}
