<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/paginator.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        Auth::requireRole('admin');

        $role = trim($_GET['role'] ?? '');
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['p'] ?? 1));

        $users = $this->userModel->getAllPaginated($page, $role, $search);
        $total = $this->userModel->countAll($role, $search);
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $pageTitle = "Users Management";
        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=users&action=create');
            }

            $name = trim($_POST['name'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            $role = trim($_POST['role'] ?? '');
            $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;

            if (empty($name) || !$email || empty($password) || empty($role)) {
                flash('error', 'All core fields are required, and email must be valid.', 'danger');
                redirect(BASE_URL . '?page=users&action=create');
            }

            $allowedRoles = ['admin', 'doctor', 'patient'];
            if (!in_array($role, $allowedRoles, true)) {
                flash('error', 'Security Alert: Invalid role constraint selection.', 'danger');
                redirect(BASE_URL . '?page=users&action=create');
            }

            if ($this->userModel->findByEmail($email) || $this->userModel->findPendingByEmail($email)) {
                flash('error', 'This email address is already registered or pending.', 'danger');
                redirect(BASE_URL . '?page=users&action=create');
            }

            if (!empty($phone) && ($this->userModel->findByPhone($phone) || $this->userModel->findPendingByPhone($phone))) {
                flash('error', 'This phone number is already registered to another user.', 'danger');
                redirect(BASE_URL . '?page=users&action=create');
            }

            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $this->userModel->create([
                'name'     => $name,
                'email'    => $email,
                'password' => $passwordHash,
                'role'     => $role,
                'phone'    => $phone
            ]);

            flash('success', 'User account created successfully.', 'success');
            redirect(BASE_URL . '?page=users');
        }

        $pageTitle = "Create New User";
        require_once __DIR__ . '/../views/users/create.php';
    }

    public function edit(): void
    {
        Auth::requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);

        $user = $this->userModel->findById($id);
        if (!$user) {
            require_once __DIR__ . '/../views/errors/404.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . "?page=users&action=edit&id=$id");
            }

            $name = trim($_POST['name'] ?? '');
            $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;

            if (empty($name)) {
                flash('error', 'Name field cannot be empty.', 'danger');
                redirect(BASE_URL . "?page=users&action=edit&id=$id");
            }

            if (!empty($phone)) {
                $existingPhone = $this->userModel->findByPhone($phone);
                if (($existingPhone && (int)$existingPhone['id'] !== $id) || $this->userModel->findPendingByPhone($phone)) {
                    flash('error', 'This phone number is already registered to another user.', 'danger');
                    redirect(BASE_URL . "?page=users&action=edit&id=$id");
                }
            }

            $avatar = $user['avatar'] ?? null;
            try {
                $avatar = $this->handleAvatarUpload($_FILES['avatar'] ?? null, $user['avatar'] ?? null, $id, $user['role']);
            } catch (RuntimeException $e) {
                flash('error', $e->getMessage(), 'danger');
                redirect(BASE_URL . "?page=users&action=edit&id=$id");
            }

            $this->userModel->update($id, [
                'name'   => $name,
                'phone'  => $phone,
                'avatar' => $avatar
            ]);

            flash('success', 'User account details updated successfully.', 'success');
            redirect(BASE_URL . '?page=users');
        }

        $pageTitle = "Edit User Specifications";
        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function toggleActive(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            flash('error', 'Unauthorized request method context.', 'danger');
            redirect(BASE_URL . '?page=users');
        }

        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=users');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id === (int)Auth::currentUser()['id']) {
            flash('error', 'Security Restriction: You are not allowed to deactivate your own active session.', 'danger');
            redirect(BASE_URL . '?page=users');
        }

        $this->userModel->toggleActive($id);
        flash('success', 'User system access authorization status altered.', 'info');
        redirect(BASE_URL . '?page=users');
    }

    public function changePassword(): void
    {
        Auth::requireRole('admin');

        $id = $_SERVER['REQUEST_METHOD'] === 'POST' ? (int)($_POST['id'] ?? 0) : (int)($_GET['id'] ?? 0);

        $user = $this->userModel->findById($id);
        if (!$user) {
            require_once __DIR__ . '/../views/errors/404.php';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . "?page=users&action=change_password&id=$id");
            }

            $password = $_POST['password'] ?? '';
            if (empty($password) || strlen($password) < 6) {
                flash('error', 'Password must be at least 6 characters long.', 'danger');
                redirect(BASE_URL . "?page=users&action=change_password&id=$id");
            }

            $newPasswordHash = password_hash($password, PASSWORD_BCRYPT);
            $this->userModel->updatePassword($id, $newPasswordHash);

            flash('success', 'User database credential password synchronized successfully.', 'success');
            redirect(BASE_URL . '?page=users');
        }

        $pageTitle = "Synchronize User Password";
        require_once __DIR__ . '/../views/users/change_password.php';
    }

    public function profile(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $currentUserId = (int)Auth::currentUser()['id'];
        $user = $this->userModel->findById($currentUserId);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=profile');
            }

            $actionType = $_POST['action_type'] ?? 'update_profile';

            if ($actionType === 'change_password') {
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                    flash('error', 'All password fields are required.', 'danger');
                    redirect(BASE_URL . '?page=profile');
                }

                if ($newPassword !== $confirmPassword) {
                    flash('error', 'New passwords do not match.', 'danger');
                    redirect(BASE_URL . '?page=profile');
                }

                if (strlen($newPassword) < 6) {
                    flash('error', 'New password must be at least 6 characters.', 'danger');
                    redirect(BASE_URL . '?page=profile');
                }

                if (!password_verify($currentPassword, $user['password'])) {
                    flash('error', 'Current password is incorrect.', 'danger');
                    redirect(BASE_URL . '?page=profile');
                }

                $hashed = password_hash($newPassword, PASSWORD_BCRYPT);
                if ($this->userModel->updatePassword($currentUserId, $hashed)) {
                    flash('success', 'Your password has been changed successfully.', 'success');
                } else {
                    flash('error', 'An error occurred while changing your password.', 'danger');
                }
                redirect(BASE_URL . '?page=profile');
            }

            $name = trim($_POST['name'] ?? '');
            $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;

            if (empty($name)) {
                flash('error', 'Profile name field cannot be empty.', 'danger');
                redirect(BASE_URL . '?page=profile');
            }

            if (!empty($phone)) {
                $existingPhone = $this->userModel->findByPhone($phone);
                if (($existingPhone && (int)$existingPhone['id'] !== $currentUserId) || $this->userModel->findPendingByPhone($phone)) {
                    flash('error', 'This phone number is already registered to another user.', 'danger');
                    redirect(BASE_URL . '?page=profile');
                }
            }

            $avatar = $user['avatar'] ?? null;
            try {
                $avatar = $this->handleAvatarUpload($_FILES['avatar'] ?? null, $user['avatar'] ?? null, $currentUserId, $user['role']);
            } catch (RuntimeException $e) {
                flash('error', $e->getMessage(), 'danger');
                redirect(BASE_URL . "?page=profile");
            }

            $this->userModel->update($currentUserId, [
                'name'   => $name,
                'phone'  => $phone,
                'avatar' => $avatar
            ]);

            $_SESSION['user']['name'] = $name;
            if ($avatar !== null) {
                $_SESSION['user']['avatar'] = $avatar;
            }

            flash('success', 'Your personal profile details updated successfully.', 'success');
            redirect(BASE_URL . '?page=profile');
        }

        $pageTitle = "My Personal Profile Spec";
        require_once __DIR__ . '/../views/profiles/edit.php';
    }

    public function pendingRequests(): void
    {
        Auth::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=users&action=pending_requests');
            }

            $reqId = (int)($_POST['request_id'] ?? 0);
            $postAction = trim($_POST['pending_action'] ?? '');

            if ($reqId <= 0) {
                flash('error', 'Invalid request identity parameter.', 'danger');
                redirect(BASE_URL . '?page=users&action=pending_requests');
            }

            $pending = $this->userModel->findPendingById($reqId);
            if (!$pending) {
                flash('error', 'Pending registration request not found.', 'danger');
                redirect(BASE_URL . '?page=users&action=pending_requests');
            }

            if ($postAction === 'approve') {
                if ($this->userModel->findByEmail($pending['email'])) {
                    flash('error', 'This email address is already registered in the system.', 'danger');
                    redirect(BASE_URL . '?page=users&action=pending_requests');
                }

                if (!empty($pending['phone']) && $this->userModel->findByPhone($pending['phone'])) {
                    flash('error', 'This phone number is already registered to an active user.', 'danger');
                    redirect(BASE_URL . '?page=users&action=pending_requests');
                }

                $tempPassword = bin2hex(random_bytes(4));
                $passwordHash = password_hash($tempPassword, PASSWORD_BCRYPT);

                $this->userModel->create([
                    'name'     => $pending['name'],
                    'email'    => $pending['email'],
                    'password' => $passwordHash,
                    'role'     => 'patient',
                    'phone'    => $pending['phone']
                ]);

                $this->userModel->approvePendingRegistration($reqId);

                flash('success', 'Registration approved. Temp password: ' . htmlspecialchars($tempPassword, ENT_QUOTES, 'UTF-8'), 'success');
            } elseif ($postAction === 'reject') {
                $this->userModel->rejectPendingRegistration($reqId);
                flash('success', 'Registration request has been rejected.', 'info');
            } else {
                flash('error', 'Invalid action parameter.', 'danger');
            }

            redirect(BASE_URL . '?page=users&action=pending_requests');
        }

        $pendingRequests = $this->userModel->getAllPendingRegistrations();

        $pageTitle = "Pending Registration Requests";
        require_once __DIR__ . '/../views/users/pending_requests.php';
    }

    private function handleAvatarUpload(?array $file, ?string $currentAvatar, int $userId, string $userRole): ?string
    {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $currentAvatar;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed. The file might be too large or corrupted (Code: ' . $file['error'] . ').');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $realMimeType = $finfo->file($file['tmp_name']);

        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($realMimeType, $allowedMimeTypes, true)) {
            throw new RuntimeException('Security Restriction: Only valid images (JPG, PNG, WEBP) are allowed.');
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            throw new RuntimeException('Security Restriction: Uploaded file is not a valid image.');
        }

        if ($file['size'] > UPLOAD_MAX_AVATAR) {
            throw new RuntimeException('Image resolution/size constraint failed. Maximum limit is 1MB.');
        }

        $ext = ($realMimeType === 'image/png') ? 'png' : (($realMimeType === 'image/webp') ? 'webp' : 'jpg');
        $newName = 'avatar_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;

        $folderName = ($userRole === 'doctor') ? 'doctor_photos/' : 'avatars/';
        $destFolder = __DIR__ . '/../public/uploads/' . $folderName;

        if (!is_dir($destFolder)) {
            mkdir($destFolder, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destFolder . $newName)) {
            if ($currentAvatar && file_exists($destFolder . $currentAvatar)) {
                unlink($destFolder . $currentAvatar);
            }
            return $newName;
        }

        throw new RuntimeException('Failed to move uploaded file on the server. Check permissions.');
    }
}
