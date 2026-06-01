<?php

declare(strict_types=1);

/**
 * @var array $doctor
 * @var array $specializations
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user-edit text-info mr-2"></i>Edit Doctor Profile: <?= sanitize($doctor['name']) ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 mx-auto">

                    <?php if (function_exists('render_flash_alerts')) {
                        render_flash_alerts('error');
                        render_flash_alerts('success');
                    } else {
                        require_once __DIR__ . '/../partials/alerts.php';
                    } ?>

                    <div class="card card-info card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Modify Operational & Identity Specification</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=doctors&action=edit&id=<?= (int)$doctor['id'] ?>" enctype="multipart/form-data" id="editDoctorForm">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="doctorName"><i class="fas fa-user mr-1 text-muted"></i> Full Name</label>
                                            <input type="text" name="name" id="doctorName" class="form-control" value="<?= sanitize($doctor['name']) ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="doctorPhone"><i class="fas fa-phone mr-1 text-muted"></i> Phone Number</label>
                                            <input type="text" name="phone" id="doctorPhone" class="form-control" value="<?= sanitize($doctor['phone'] ?? '') ?>" placeholder="e.g., +9665XXXXXXXX (Optional)">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="specializationSelect"><i class="fas fa-stethoscope mr-1 text-muted"></i> Medical Specialization</label>
                                            <select name="specialization_id" id="specializationSelect" class="form-control custom-select" required>
                                                <?php foreach ($specializations as $s): ?>
                                                    <option value="<?= (int)$s['id'] ?>" <?= (int)$s['id'] === (int)$doctor['specialization_id'] ? 'selected' : '' ?>>
                                                        <?= sanitize($s['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="consultationFee"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Consultation Fee ($)</label>
                                            <input type="number" step="0.01" min="0" name="consultation_fee" id="consultationFee" class="form-control" value="<?= (float)$doctor['consultation_fee'] ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="doctorBio"><i class="fas fa-file-medical-alt mr-1 text-muted"></i> Professional Bio / Credentials</label>
                                    <textarea name="bio" id="doctorBio" class="form-control" rows="3" placeholder="Update background details..." maxlength="500"><?= sanitize($doctor['bio'] ?? '') ?></textarea>
                                </div>

                                <?php $selDays = !empty($doctor['available_days']) ? explode(',', $doctor['available_days']) : []; ?>

                                <div class="form-group">
                                    <label class="d-block"><i class="fas fa-business-time mr-1 text-muted"></i> Weekly Available Working Days</label>
                                    <span id="daysValidationError" class="text-danger small font-weight-bold d-none mb-2 d-block"><i class="fas fa-exclamation-triangle mr-1"></i> Constraint Failed: You must select at least one working day for this doctor schedule.</span>

                                    <div class="p-3 bg-light rounded border d-flex flex-wrap align-items-center">
                                        <?php
                                        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
                                        foreach ($days as $index => $d):
                                        ?>
                                            <div class="custom-control custom-checkbox mr-4 my-1">
                                                <input type="checkbox"
                                                    name="available_days[]"
                                                    value="<?= $d ?>"
                                                    id="day_<?= $index ?>"
                                                    class="custom-control-input day-checkbox"
                                                    <?= in_array($d, $selDays, true) ? 'checked' : '' ?>>
                                                <label class="custom-control-label font-weight-normal style-checkbox-label" style="cursor:pointer;" for="day_<?= $index ?>"><?= $d ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="form-group border-top pt-3 mt-4">
                                    <label for="doctorPhoto"><i class="fas fa-image mr-1 text-muted"></i> Doctor Profile Photo</label>
                                    <div class="custom-file mb-3">
                                        <input type="file" name="doctor_photo" id="doctorPhoto" class="custom-file-input" accept="image/*">
                                        <label class="custom-file-label" for="doctorPhoto">Choose new image asset...</label>
                                    </div>

                                    <div class="d-flex align-items-center mt-3 p-2 bg-light rounded border style-preview-box" style="max-width: 350px;">
                                        <div class="mr-3">
                                            <?php if (!empty($doctor['avatar'])): ?>
                                                <img id="avatarPreview" src="<?= BASE_URL ?>public/uploads/doctor_photos/<?= sanitize($doctor['avatar']) ?>" height="80" width="80" class="rounded shadow-sm border object-fit-cover" alt="Doctor Avatar">
                                            <?php else: ?>
                                                <img id="avatarPreview" src="<?= BASE_URL ?>public/assets/adminlte/dist/img/avatar5.png" height="80" width="80" class="rounded shadow-sm border object-fit-cover" alt="Default Avatar">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="d-block font-weight-bold text-xs text-secondary">Asset Preview Status:</span>
                                            <small id="previewStatusText" class="text-xs text-muted font-italic">Displaying current server record</small>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light">
                                <a href="<?= BASE_URL ?>?page=doctors" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to Directory
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-info shadow-sm px-4 font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Save Changes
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
        const editDoctorForm = document.getElementById('editDoctorForm');
        const daysValidationError = document.getElementById('daysValidationError');
        const doctorPhoto = document.getElementById('doctorPhoto');
        const avatarPreview = document.getElementById('avatarPreview');
        const previewStatusText = document.getElementById('previewStatusText');

        if (editDoctorForm) {
            editDoctorForm.addEventListener('submit', function(e) {
                const checkedDays = document.querySelectorAll('.day-checkbox:checked');

                if (checkedDays.length === 0) {
                    e.preventDefault();
                    daysValidationError.classList.remove('d-none');
                    window.scrollTo({
                        top: daysValidationError.offsetTop - 100,
                        behavior: 'smooth'
                    });
                    return false;
                }

                daysValidationError.classList.add('d-none');
                return true;
            });
        }

        if (doctorPhoto) {
            doctorPhoto.addEventListener('change', function() {
                const file = this.files[0];

                if (file) {
                    this.nextElementSibling.innerText = file.name;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;
                        previewStatusText.innerHTML = '<span class="text-warning font-weight-bold"><i class="fas fa-edit"></i> New file selected (Unsaved)</span>';
                    };
                    reader.readAsDataURL(file);
                } else {
                    this.nextElementSibling.innerText = "Choose new image asset...";
                }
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