<?php

declare(strict_types=1);

/**
 * @var array $user
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

$cleanUserId = (int)($user['id'] ?? 0);
$pageTitle = "Edit User Profile #" . $cleanUserId;

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';

$targetRole = $user['role'] ?? 'patient';
$avatarDir = ($targetRole === 'doctor') ? 'doctor_photos/' : 'avatars/';
$avatarFile = $user['avatar'] ?? '';
$defaultAvatar = BASE_URL . 'public/assets/adminlte/dist/img/avatar5.png';

$avatarSrc = !empty($avatarFile)
    ? BASE_URL . 'public/uploads/' . $avatarDir . sanitize($avatarFile)
    : $defaultAvatar;
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user-edit text-info mr-2"></i>Edit User Registry</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=users">Users</a></li>
                        <li class="breadcrumb-item active">Edit #<?= $cleanUserId ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 mx-auto">

                    <?php if (function_exists('render_flash_alerts')) {
                        render_flash_alerts('error');
                        render_flash_alerts('success');
                    } else {
                        require_once __DIR__ . '/../partials/alerts.php';
                    } ?>

                    <div class="card card-info card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">Account Operational Specification</h3>
                            <div class="card-tools">
                                <span class="badge badge-dark p-2 text-xs text-uppercase"><i class="fas fa-user-tag mr-1 text-info"></i> Account Role: <?= sanitize($targetRole) ?></span>
                            </div>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=users&action=edit&id=<?= $cleanUserId ?>" enctype="multipart/form-data" id="editUserForm" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="userName">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text"
                                            name="name"
                                            id="userName"
                                            class="form-control"
                                            placeholder="Modify user full name"
                                            value="<?= sanitize($_POST['name'] ?? $user['name']) ?>"
                                            required>
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-user"></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="userPhone">Phone Number</label>
                                    <div class="input-group">
                                        <input type="text"
                                            name="phone"
                                            id="userPhone"
                                            class="form-control"
                                            placeholder="e.g., +9665XXXXXXXX (Optional)"
                                            value="<?= sanitize($_POST['phone'] ?? $user['phone'] ?? '') ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text bg-white text-muted"><span class="fas fa-phone"></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group border-top pt-3 mt-4">
                                    <label for="avatarFile">Update Profile Image Asset</label>

                                    <span id="fileValidationError" class="text-danger small font-weight-bold d-none mb-2 d-block">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Constraint Failed: File must be an image (JPEG/PNG) and strictly less than 1.00 MB.
                                    </span>

                                    <div class="custom-file mb-3 shadow-sm rounded">
                                        <input type="file" name="avatar" id="avatarFile" class="custom-file-input" accept="image/jpeg, image/png, image/jpg">
                                        <label class="custom-file-label border-secondary" for="avatarFile">Choose image file (Max 1MB)...</label>
                                    </div>

                                    <div class="d-flex align-items-center mt-3 p-2 bg-light rounded border" style="max-width: 380px;">
                                        <div class="mr-3">
                                            <img id="avatarPreview" src="<?= $avatarSrc ?>" height="70" width="70" class="rounded shadow-sm border object-fit-cover" alt="User Avatar Preview">
                                        </div>
                                        <div>
                                            <span class="d-block font-weight-bold text-xs text-secondary">Asset Registry Status:</span>
                                            <small id="previewStatusText" class="text-xs text-muted font-italic">Displaying current synchronized database record</small>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light border-top">
                                <a href="<?= BASE_URL ?>?page=users" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Cancel & Return
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-info shadow-sm px-4 font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Save Account Updates
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const avatarFile = document.getElementById('avatarFile');
        const avatarPreview = document.getElementById('avatarPreview');
        const previewStatusText = document.getElementById('previewStatusText');
        const fileValidationError = document.getElementById('fileValidationError');
        const submitBtn = document.getElementById('submitBtn');

        if (avatarFile) {
            avatarFile.addEventListener('change', function() {
                const file = this.files[0];
                const label = this.nextElementSibling;

                if (!file) {
                    if (label) label.textContent = "Choose image file (Max 1MB)...";
                    fileValidationError.classList.add('d-none');
                    this.classList.remove('is-invalid');
                    submitBtn.disabled = false;
                    return;
                }

                if (label) label.textContent = file.name;

                const maxSizeInBytes = 1 * 1024 * 1024;
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

                const hasValidType = allowedTypes.includes(file.type);
                const hasValidSize = file.size <= maxSizeInBytes;

                if (!hasValidType || !hasValidSize) {
                    fileValidationError.classList.remove('d-none');
                    this.classList.add('is-invalid');
                    submitBtn.disabled = true;

                    if (!hasValidType) {
                        fileValidationError.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Format Error: Invalid type. Only official <strong>JPEG, JPG, or PNG</strong> image formats are allowed.';
                    } else {
                        fileValidationError.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Size Error: File is too large (<strong>' + (file.size / (1024 * 1024)).toFixed(2) + ' MB</strong>). Maximum limit is 1.00 MB.';
                    }
                    return;
                }

                fileValidationError.classList.add('d-none');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                submitBtn.disabled = false;

                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                    previewStatusText.innerHTML = '<span class="text-warning font-weight-bold"><i class="fas fa-edit"></i> New asset selected (Unsaved adjustments)</span>';
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>

<style>
    .object-fit-cover {
        object-fit: cover;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>