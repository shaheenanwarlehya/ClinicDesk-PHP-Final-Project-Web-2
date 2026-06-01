<?php

declare(strict_types=1);

/**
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
                    <h1><i class="fas fa-user-plus text-primary mr-2"></i>Add New Specialized Doctor</h1>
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

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Doctor Credentials & Profile Specification</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=doctors&action=create" id="addDoctorForm">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="doctorName"><i class="fas fa-user mr-1 text-muted"></i> Full Name</label>
                                            <input type="text" name="name" id="doctorName" class="form-control" placeholder="e.g., Dr. Alexander Fleming" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="doctorEmail"><i class="fas fa-envelope mr-1 text-muted"></i> Email Address</label>
                                            <input type="email" name="email" id="doctorEmail" class="form-control" placeholder="e.g., doctor@clinicdesk.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="passwordField"><i class="fas fa-lock mr-1 text-muted"></i> Account Password</label>
                                            <div class="input-group">
                                                <input type="password"
                                                    name="password"
                                                    id="passwordField"
                                                    class="form-control"
                                                    placeholder="Create strong initial password"
                                                    minlength="6"
                                                    required>
                                                <div class="input-group-append">
                                                    <button type="button" class="input-group-text bg-white text-muted" onclick="togglePasswordVisibility()" style="cursor: pointer; border: 1px solid #ced4da;">
                                                        <span class="fas fa-eye-slash" id="togglePasswordIcon"></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="doctorPhone"><i class="fas fa-phone mr-1 text-muted"></i> Phone Number</label>
                                            <input type="text" name="phone" id="doctorPhone" class="form-control" placeholder="e.g., +9665XXXXXXXX (Optional)">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="specializationSelect"><i class="fas fa-stethoscope mr-1 text-muted"></i> Medical Specialization</label>
                                            <select name="specialization_id" id="specializationSelect" class="form-control custom-select" required>
                                                <option value="">-- Choose Specialization --</option>
                                                <?php foreach ($specializations as $s): ?>
                                                    <option value="<?= (int)$s['id'] ?>"><?= sanitize($s['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="consultationFee"><i class="fas fa-money-bill-wave mr-1 text-muted"></i> Consultation Fee ($)</label>
                                            <input type="number" step="0.01" min="0" name="consultation_fee" id="consultationFee" class="form-control" value="0.00" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="doctorBio"><i class="fas fa-file-medical-alt mr-1 text-muted"></i> Professional Bio / Credentials</label>
                                    <textarea name="bio" id="doctorBio" class="form-control" rows="3" placeholder="Brief details about the doctor's experience, universities or achievements (Optional)..." maxlength="500"></textarea>
                                </div>

                                <div class="form-group">
                                    <label class="d-block"><i class="fas fa-business-time mr-1 text-muted"></i> Weekly Available Working Days</label>
                                    <span id="daysValidationError" class="text-danger small font-weight-bold d-none mb-2 d-block"><i class="fas fa-exclamation-triangle mr-1"></i> Constraint Failed: You must select at least one working day for this doctor.</span>

                                    <div class="p-3 bg-light rounded border d-flex flex-wrap align-items-center">
                                        <?php
                                        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
                                        foreach ($days as $index => $d):

                                            $isDefaultChecked = in_array($d, ['Sun', 'Mon', 'Tue', 'Wed', 'Thu'], true);
                                        ?>
                                            <div class="custom-control custom-checkbox mr-4 my-1">
                                                <input type="checkbox"
                                                    name="available_days[]"
                                                    value="<?= $d ?>"
                                                    id="day_<?= $index ?>"
                                                    class="custom-control-input day-checkbox"
                                                    <?= $isDefaultChecked ? 'checked' : '' ?>>
                                                <label class="custom-control-label font-weight-normal style-checkbox-label" style="cursor:pointer;" for="day_<?= $index ?>"><?= $d ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light">
                                <a href="<?= BASE_URL ?>?page=doctors" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Cancel & Return
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-primary shadow-sm px-4">
                                    <i class="fas fa-check-circle mr-1"></i> Create Doctor Account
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
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('passwordField');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            togglePasswordIcon.classList.remove('fa-eye-slash');
            togglePasswordIcon.classList.add('fa-eye');
        } else {
            passwordField.type = 'password';
            togglePasswordIcon.classList.remove('fa-eye');
            togglePasswordIcon.classList.add('fa-eye-slash');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const addDoctorForm = document.getElementById('addDoctorForm');
        const daysValidationError = document.getElementById('daysValidationError');

        if (addDoctorForm) {
            addDoctorForm.addEventListener('submit', function(e) {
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
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>