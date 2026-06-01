<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/paginator.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class DoctorController
{
    public function index(): void
    {
        Auth::requireRole('admin', 'doctor');
        $doctorModel = new DoctorModel();
        $page = max(1, (int)($_GET['p'] ?? 1));

        $doctors = $doctorModel->getAllPaginated($page);
        $total = $doctorModel->countAll();
        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);

        $pageTitle = "Doctors Management";
        require_once __DIR__ . '/../views/doctors/index.php';
    }

    public function create(): void
    {
        Auth::requireRole('admin');
        $specializations = (new SpecializationModel())->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=doctors&action=create');
            }

            if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['specialization_id'])) {
                flash('error', 'All required fields must be filled.', 'danger');
                redirect(BASE_URL . '?page=doctors&action=create');
            }

            $userModel = new UserModel();
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

            if ($userModel->findByEmail($email)) {
                flash('error', 'This email address is already registered.', 'danger');
                redirect(BASE_URL . '?page=doctors&action=create');
            }

            $passwordHash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $allowedDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            $submittedDays = is_array($_POST['available_days'] ?? null) ? $_POST['available_days'] : [];
            $filteredDays = array_filter($submittedDays, fn($d) => in_array($d, $allowedDays, true));
            $days = !empty($filteredDays) ? implode(',', $filteredDays) : 'Sun,Mon,Tue,Wed,Thu';

            $db = Database::getInstance();
            $conn = $db->getConnection();

            try {
                $conn->begin_transaction();

                $userId = $userModel->create([
                    'name'     => trim($_POST['name']),
                    'email'    => $email,
                    'password' => $passwordHash,
                    'role'     => 'doctor',
                    'phone'    => !empty($_POST['phone']) ? trim($_POST['phone']) : null
                ]);

                if (!$userId) {
                    throw new RuntimeException("Failed to create user core record.");
                }

                $doctorModel = new DoctorModel();
                $doctorModel->create([
                    'user_id'           => $userId,
                    'specialization_id' => (int)$_POST['specialization_id'],
                    'bio'               => trim($_POST['bio'] ?? ''),
                    'consultation_fee'  => (float)($_POST['consultation_fee'] ?? 0),
                    'available_days'    => $days
                ]);

                $conn->commit();

                flash('success', 'Doctor account and clinical profile created successfully.', 'success');
                redirect(BASE_URL . '?page=doctors');
            } catch (Throwable $e) {

                $conn->rollback();
                error_log("Doctor Creation Transaction Failed: " . $e->getMessage());
                flash('error', 'Critical Error: Could not save doctor profile. Operation rolled back.', 'danger');
                redirect(BASE_URL . '?page=doctors&action=create');
            }
        }

        $pageTitle = "Add a New Doctor";
        require_once __DIR__ . '/../views/doctors/create.php';
    }

    public function edit(): void
    {
        Auth::requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);

        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByIdWithUser($id);

        if (!$doctor) {
            require_once __DIR__ . '/../views/errors/404.php';
            exit;
        }

        $specializations = (new SpecializationModel())->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
            }

            $allowedDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            $submittedDays = is_array($_POST['available_days'] ?? null) ? $_POST['available_days'] : [];
            $filteredDays = array_filter($submittedDays, fn($d) => in_array($d, $allowedDays, true));
            $days = !empty($filteredDays) ? implode(',', $filteredDays) : 'Sun,Mon,Tue,Wed,Thu';
            $avatarName = $doctor['avatar'] ?? null;

            if (isset($_FILES['doctor_photo']) && $_FILES['doctor_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['doctor_photo'];

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    flash('error', 'File upload failed. The file might be too large or corrupted (Code: ' . $file['error'] . ').', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }

                if ($file['size'] > UPLOAD_MAX_DOCTOR_PHOTO) {
                    flash('error', 'Uploaded image size exceeds the maximum limit.', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $realMimeType = $finfo->file($file['tmp_name']);

                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!in_array($realMimeType, $allowedMimeTypes, true)) {
                    flash('error', 'Security Alert: Only valid images (JPG, PNG, WEBP) are allowed.', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }

                if (@getimagesize($file['tmp_name']) === false) {
                    flash('error', 'Security Restriction: Uploaded file is not a valid image.', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }

                $ext = ($realMimeType === 'image/png') ? 'png' : (($realMimeType === 'image/webp') ? 'webp' : 'jpg');
                $newName = 'doctor_' . $id . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $dest = __DIR__ . '/../public/uploads/doctor_photos/' . $newName;

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $avatarName = $newName;
                } else {
                    flash('error', 'Failed to save uploaded image on the server.', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }
            }

            $doctorModel->update($id, [
                'specialization_id' => (int)$_POST['specialization_id'],
                'bio'               => trim($_POST['bio'] ?? ''),
                'consultation_fee'  => (float)($_POST['consultation_fee'] ?? 0),
                'available_days'    => $days
            ]);

            $userModel = new UserModel();
            $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;

            if ($phone !== null) {
                $existingPhone = $userModel->findByPhone($phone);
                if (($existingPhone && (int)$existingPhone['id'] !== (int)$doctor['user_id']) || $userModel->findPendingByPhone($phone)) {
                    flash('error', 'This phone number is already registered to another user.', 'danger');
                    redirect(BASE_URL . "?page=doctors&action=edit&id=$id");
                }
            }

            $userModel->update((int)$doctor['user_id'], [
                'name'   => trim($_POST['name']),
                'phone'  => $phone,
                'avatar' => $avatarName
            ]);

            flash('success', 'Doctor medical profile and account details updated successfully.', 'success');
            redirect(BASE_URL . '?page=doctors');
        }

        $pageTitle = "Edit Doctor Profile";
        require_once __DIR__ . '/../views/doctors/edit.php';
    }
}
