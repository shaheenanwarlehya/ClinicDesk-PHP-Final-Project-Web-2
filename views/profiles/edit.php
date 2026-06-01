<?php

declare(strict_types=1);

/**
 * @var array $user
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin', 'doctor', 'patient');

$role = Auth::role();
$pageTitle = "Account Profile Settings";

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';

$avatarDir = ($role === 'doctor') ? 'doctor_photos/' : 'avatars/';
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
                    <h1><i class="fas fa-user-cog text-primary mr-2"></i>Edit Personal Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profile Settings</li>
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

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Identity & Contact Credentials</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=profile" enctype="multipart/form-data" id="profileForm" autocomplete="off">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                            <input type="hidden" name="action_type" value="update_profile">

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="userName"><i class="fas fa-user mr-1 text-muted"></i> Full Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                        name="name"
                                        id="userName"
                                        class="form-control"
                                        value="<?= sanitize($_POST['name'] ?? $user['name']) ?>"
                                        placeholder="Enter your profile full name"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label for="userPhone"><i class="fas fa-phone mr-1 text-muted"></i> Phone Number</label>
                                    <input type="text"
                                        name="phone"
                                        id="userPhone"
                                        class="form-control"
                                        value="<?= sanitize($_POST['phone'] ?? $user['phone'] ?? '') ?>"
                                        placeholder="e.g., +9665XXXXXXXX (Optional)">
                                </div>

                                <div class="form-group border-top pt-3 mt-4">
                                    <label for="avatarFile"><i class="fas fa-image mr-1 text-muted"></i> Update Profile Avatar</label>

                                    <span id="fileValidationError" class="text-danger small font-weight-bold d-none mb-2 d-block">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Constraint Failed: File must be an image (JPEG/PNG) and strictly less than 1.00 MB.
                                    </span>

                                    <div class="custom-file mb-3 shadow-sm rounded">
                                        <input type="file" name="avatar" id="avatarFile" class="custom-file-input" accept="image/jpeg, image/png, image/jpg">
                                        <label class="custom-file-label border-secondary" for="avatarFile">Choose image file (Max 1MB)...</label>
                                    </div>

                                    <div class="d-flex align-items-center mt-3 p-2 bg-light rounded border" style="max-width: 380px;">
                                        <div class="mr-3">
                                            <img id="avatarPreview" src="<?= $avatarSrc ?>" height="80" width="80" class="rounded-circle shadow-sm border object-fit-cover" alt="User Avatar Preview">
                                        </div>
                                        <div>
                                            <span class="d-block font-weight-bold text-xs text-secondary">Avatar Status:</span>
                                            <small id="previewStatusText" class="text-xs text-muted font-italic">Displaying active profile image record</small>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light border-top">
                                <a href="<?= BASE_URL ?>?page=dashboard" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-primary shadow-sm px-4 font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Save Profile Changes
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-warning card-outline shadow-sm mt-4">
                        <div class="card-header">
                            <h3 class="card-title">Security Settings: Change Password</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=profile" autocomplete="off" id="changePasswordForm">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                            <input type="hidden" name="action_type" value="change_password">

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="current_password"><i class="fas fa-key mr-1 text-muted"></i> Current Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Enter current password" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-password bg-white" data-target="current_password">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="new_password"><i class="fas fa-lock mr-1 text-muted"></i> New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Enter new password (min 6 chars)" minlength="6" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-password bg-white" data-target="new_password">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password"><i class="fas fa-lock mr-1 text-muted"></i> Confirm New Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Re-enter new password" minlength="6" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary toggle-password bg-white" data-target="confirm_password">
                                                <i class="fas fa-eye-slash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer d-flex justify-content-end bg-light border-top">
                                <button type="submit" class="btn btn-warning shadow-sm font-weight-bold">
                                    <i class="fas fa-sync-alt mr-1"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<link href="<?= BASE_URL ?>public/assets/adminlte/plugins/cropper/cropper.min.css" rel="stylesheet">
<script src="<?= BASE_URL ?>public/assets/adminlte/plugins/cropper/cropper.min.js"></script>

<div class="modal fade" id="cropModal" tabindex="-1" role="dialog" aria-labelledby="cropModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="cropModalLabel"><i class="fas fa-crop mr-2"></i>Crop Profile Image</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" id="closeCropTop">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center bg-light">
                <div class="img-container" style="max-height: 400px; width: 100%;">
                    <img id="imageToCrop" src="" alt="Picture to crop" style="max-width: 100%; display: block;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cancelCropBtn">Cancel</button>
                <button type="button" class="btn btn-primary" id="cropAndSaveBtn"><i class="fas fa-check mr-1"></i> Crop & Apply</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const inputField = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (inputField.type === 'password') {
                    inputField.type = 'text';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    inputField.type = 'password';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        });

        const changePasswordForm = document.getElementById('changePasswordForm');
        if (changePasswordForm) {
            changePasswordForm.addEventListener('submit', function(e) {
                var pass = document.getElementById('new_password').value;
                var confirm = document.getElementById('confirm_password').value;
                if (pass !== confirm) {
                    e.preventDefault();
                    alert('Validation Error: New passwords do not match. Please try again.');
                }
            });
        }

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
                        fileValidationError.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Size Error: File is too large (<strong>' + (file.size / (1024 * 1024)).toFixed(2) + ' MB</strong>). Maximum allowed limit is 1.00 MB.';
                    }
                    return;
                }

                fileValidationError.classList.add('d-none');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                submitBtn.disabled = true;

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imageToCrop').src = e.target.result;
                    $('#cropModal').modal('show');
                };
                reader.readAsDataURL(file);
            });
        }

        let cropper;
        $('#cropModal').on('shown.bs.modal', function() {
            const image = document.getElementById('imageToCrop');
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 0.8,
                responsive: true,
            });
        }).on('hidden.bs.modal', function() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        function getAutoFillColor(canvas) {
            const ctx = canvas.getContext('2d');
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const data = imageData.data;
            let r = 0,
                g = 0,
                b = 0,
                count = 0;

            for (let i = 0; i < data.length; i += 4) {
                if (data[i + 3] > 128) {
                    r += data[i];
                    g += data[i + 1];
                    b += data[i + 2];
                    count++;
                }
            }

            if (count === 0) return '#ffffff';

            const luminance = (0.299 * (r / count) + 0.587 * (g / count) + 0.114 * (b / count)) / 255;
            return luminance > 0.9 ? '#000000' : '#ffffff';
        }

        document.getElementById('cropAndSaveBtn').addEventListener('click', function() {
            if (cropper) {
                let tempCanvas = cropper.getCroppedCanvas({
                    width: 300,
                    height: 300,
                });

                const autoColor = getAutoFillColor(tempCanvas);

                const canvas = cropper.getCroppedCanvas({
                    width: 300,
                    height: 300,
                    fillColor: autoColor
                });

                canvas.toBlob(function(blob) {
                    const url = URL.createObjectURL(blob);
                    avatarPreview.src = url;
                    previewStatusText.innerHTML = '<span class="text-success font-weight-bold"><i class="fas fa-check"></i> Cropped image ready to save</span>';

                    const originalName = avatarFile.files[0] ? avatarFile.files[0].name : 'avatar.jpg';
                    const fileExt = originalName.split('.').pop().toLowerCase();
                    const newFileName = (fileExt === 'jpeg' || fileExt === 'jpg') ? originalName : originalName.replace(/\.[^/.]+$/, "") + ".jpg";

                    const croppedFile = new File([blob], newFileName, {
                        type: blob.type,
                        lastModified: new Date().getTime()
                    });

                    const container = new DataTransfer();
                    container.items.add(croppedFile);
                    avatarFile.files = container.files;

                    submitBtn.disabled = false;
                    $('#cropModal').modal('hide');
                }, 'image/jpeg', 0.9);
            }
        });

        document.getElementById('cancelCropBtn').addEventListener('click', function() {
            avatarFile.value = '';
            const label = avatarFile.nextElementSibling;
            if (label) label.textContent = 'Choose image file (Max 1MB)...';
            avatarPreview.src = '<?= $avatarSrc ?>';
            previewStatusText.innerHTML = '<span class="text-xs text-muted font-italic">Displaying active profile image record</span>';
            avatarFile.classList.remove('is-valid');
            submitBtn.disabled = false;
        });

        document.getElementById('closeCropTop').addEventListener('click', function() {
            document.getElementById('cancelCropBtn').click();
        });

    });
</script>

<style>
    .object-fit-cover {
        object-fit: cover;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>