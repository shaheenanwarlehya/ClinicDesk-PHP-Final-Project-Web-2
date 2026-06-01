<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect(BASE_URL . '?page=dashboard');
        }

        $csrfToken = CSRF::generateToken();
        $pageTitle = "Login - ClinicDesk";
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed. Anti-CSRF protection enforced.', 'danger');
            redirect(BASE_URL . '?page=login');
        }

        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            flash('error', 'Please enter both email/phone and password.', 'danger');
            redirect(BASE_URL . '?page=login');
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($identifier);
        if (!$user) {
            $user = $userModel->findByPhone($identifier);
        }

        if (!$user) {
            flash('error', 'Invalid email/phone or password.', 'danger');
            redirect(BASE_URL . '?page=login');
        }

        if ((int)$user['is_active'] !== 1) {
            flash('error', 'Your account has been suspended. Please contact the system administrator.', 'warning');
            redirect(BASE_URL . '?page=login');
        }

        if (!password_verify($password, $user['password'])) {
            flash('error', 'Invalid email or password.', 'danger');
            redirect(BASE_URL . '?page=login');
        }

        Auth::login($user);

        flash('success', 'Welcome back, ' . htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'), 'success');
        redirect(BASE_URL . '?page=dashboard');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Invalid security token on logout action.', 'danger');
                redirect(BASE_URL . '?page=dashboard');
            }

            Auth::logout();
            flash('success', 'You have been successfully logged out.', 'success');
        }

        redirect(BASE_URL . '?page=login');
    }

    public function requestAccountForm(): void
    {
        if (Auth::check()) {
            redirect(BASE_URL . '?page=dashboard');
        }

        $csrfToken = CSRF::generateToken();
        $pageTitle = "Request Patient Account - ClinicDesk";
        require_once __DIR__ . '/../views/auth/request_account.php';
    }

    public function requestAccountSubmit(): void
    {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=request_account');
        }

        $name = trim($_POST['name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $reason = trim($_POST['reason'] ?? '');

        if (empty($name) || !$email || empty($phone) || empty($reason)) {
            flash('error', 'All fields are strictly required, and email must be valid.', 'danger');
            redirect(BASE_URL . '?page=request_account');
        }

        $userModel = new UserModel();

        if ($userModel->findByEmail($email) || $userModel->findPendingByEmail($email)) {
            flash('error', 'This email address is already registered or has a pending request in our system.', 'danger');
            redirect(BASE_URL . '?page=request_account');
        }

        if (!empty($phone) && ($userModel->findByPhone($phone) || $userModel->findPendingByPhone($phone))) {
            flash('error', 'This phone number is already registered to another user.', 'danger');
            redirect(BASE_URL . '?page=request_account');
        }

        $isRequested = $userModel->createPendingRegistration($name, $email, $phone, $reason);

        if ($isRequested) {
            flash('success', 'Your registration request has been submitted successfully. An administrator will review your account shortly.', 'success');
            redirect(BASE_URL . '?page=login');
        } else {
            flash('error', 'Failed to submit registration request. Please try again later.', 'danger');
            redirect(BASE_URL . '?page=request_account');
        }
    }

    public function firstLoginForm(): void
    {
        if (!Auth::check() || !isset($_SESSION['user']['first_login']) || $_SESSION['user']['first_login'] !== 1) {
            redirect(BASE_URL . '?page=dashboard');
        }

        $csrfToken = CSRF::generateToken();
        $pageTitle = "Action Required: Secure Your Account - ClinicDesk";
        require_once __DIR__ . '/../views/auth/first_login.php';
    }

    public function firstLoginSubmit(): void
    {
        if (!Auth::check() || !isset($_SESSION['user']['first_login']) || $_SESSION['user']['first_login'] !== 1) {
            redirect(BASE_URL . '?page=dashboard');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            flash('error', 'All fields are strictly required.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }

        if ($newPassword !== $confirmPassword) {
            flash('error', 'The new passwords do not match.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }

        if (strlen($newPassword) < 8 || !preg_match('/[a-z]/i', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            flash('error', 'New password must be at least 8 characters long and contain both letters and numbers.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }

        $userModel = new UserModel();
        $user = $userModel->findById((int)$_SESSION['user']['id']);

        $userWithHash = $userModel->findByEmail($user['email']);

        if (!$userWithHash || !password_verify($currentPassword, $userWithHash['password'])) {
            flash('error', 'Invalid current password.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);

        $model = $userModel;
        if ($model->updatePasswordAndFirstLogin((int)$user['id'], $newHash)) {
            $_SESSION['user']['first_login'] = 0;
            flash('success', 'Your password has been secured successfully. Welcome to your dashboard.', 'success');
            redirect(BASE_URL . '?page=dashboard');
        } else {
            flash('error', 'Failed to secure your account. Please contact the administrator.', 'danger');
            redirect(BASE_URL . '?page=first_login');
        }
    }

    public function forgotPasswordForm(): void
    {
        if (Auth::check()) {
            redirect(BASE_URL . '?page=dashboard');
        }
        $csrfToken = CSRF::generateToken();
        $pageTitle = "Forgot Password - ClinicDesk";
        require_once __DIR__ . '/../views/auth/forgot_password.php';
    }

    public function forgotPasswordSubmit(): void
    {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=forgot_password');
        }

        $identifier = trim($_POST['identifier'] ?? '');
        if (empty($identifier)) {
            flash('error', 'Email or Phone Number is required.', 'danger');
            redirect(BASE_URL . '?page=forgot_password');
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($identifier);
        if (!$user) {
            $user = $userModel->findByPhone($identifier);
        }

        if (!$user) {
            flash('error', 'No account found with that email or phone number.', 'danger');
            redirect(BASE_URL . '?page=forgot_password');
        }

        $code = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        if ($userModel->createPasswordResetToken((int)$user['id'], $code)) {
            flash('info', 'DEVELOPMENT MODE: Your password reset code is: <strong>' . $code . '</strong>', 'info');
            redirect(BASE_URL . '?page=verify_code&identifier=' . urlencode($identifier));
        } else {
            flash('error', 'Failed to generate reset code. Please try again later.', 'danger');
            redirect(BASE_URL . '?page=forgot_password');
        }
    }

    public function verifyCodeForm(): void
    {
        if (Auth::check()) {
            redirect(BASE_URL . '?page=dashboard');
        }
        $identifier = $_GET['identifier'] ?? '';
        $csrfToken = CSRF::generateToken();
        $pageTitle = "Verify Reset Code - ClinicDesk";
        require_once __DIR__ . '/../views/auth/verify_code.php';
    }

    public function verifyCodeSubmit(): void
    {
        $identifier = trim($_POST['identifier'] ?? '');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=verify_code&identifier=' . urlencode($identifier));
        }

        $code = trim($_POST['code'] ?? '');

        $resetRecord = (new UserModel())->verifyPasswordResetToken($identifier, $code);
        if ($resetRecord) {
            $_SESSION['password_reset_user_id'] = $resetRecord['user_id'];
            $_SESSION['password_reset_identifier'] = $identifier;
            flash('success', 'Code verified successfully. Please enter your new password.', 'success');
            redirect(BASE_URL . '?page=reset_password');
        } else {
            flash('error', 'Invalid or expired reset code.', 'danger');
            redirect(BASE_URL . '?page=verify_code&identifier=' . urlencode($identifier));
        }
    }

    public function resetPasswordForm(): void
    {
        if (Auth::check() || !isset($_SESSION['password_reset_user_id'])) {
            redirect(BASE_URL . '?page=login');
        }
        $csrfToken = CSRF::generateToken();
        $pageTitle = "Reset Password - ClinicDesk";
        require_once __DIR__ . '/../views/auth/reset_password.php';
    }

    public function resetPasswordSubmit(): void
    {
        if (!isset($_SESSION['password_reset_user_id'])) {
            redirect(BASE_URL . '?page=login');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=reset_password');
        }

        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (strlen($password) < 6) {
            flash('error', 'Password must be at least 6 characters.', 'danger');
            redirect(BASE_URL . '?page=reset_password');
        }

        if ($password !== $confirm) {
            flash('error', 'Passwords do not match.', 'danger');
            redirect(BASE_URL . '?page=reset_password');
        }

        $userId = (int)$_SESSION['password_reset_user_id'];
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        if ((new UserModel())->updatePassword($userId, $hashed)) {
            (new UserModel())->clearPasswordResetTokens($userId);
            unset($_SESSION['password_reset_user_id'], $_SESSION['password_reset_email']);
            flash('success', 'Your password has been successfully reset. You can now login.', 'success');
            redirect(BASE_URL . '?page=login');
        } else {
            flash('error', 'An error occurred while resetting the password.', 'danger');
            redirect(BASE_URL . '?page=reset_password');
        }
    }
}
