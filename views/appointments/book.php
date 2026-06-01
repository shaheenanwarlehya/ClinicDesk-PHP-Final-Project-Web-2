<?php

declare(strict_types=1);

/**
 * @var array $doctors
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('patient');

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-calendar-plus text-primary mr-2"></i>Book an Appointment</h1>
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
                        render_flash_alerts('warning');
                        render_flash_alerts('info');
                    } else {
                        require_once __DIR__ . '/../partials/alerts.php';
                    } ?>

                    <div class="card card-primary card-outline shadow">
                        <div class="card-header">
                            <h3 class="card-title">Appointment Specification Form</h3>
                        </div>

                        <form method="POST" action="<?= BASE_URL ?>?page=appointments&action=book" id="bookingForm">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                            <div class="card-body">

                                <div class="form-group">
                                    <label for="doctorSelect"><i class="fas fa-user-md mr-1"></i> Target Doctor</label>
                                    <select name="doctor_id" id="doctorSelect" class="form-control custom-select" required>
                                        <option value="">-- Choose Specialised Doctor --</option>
                                        <?php foreach ($doctors as $doc): ?>
                                            <option value="<?= (int)$doc['id'] ?>"
                                                data-days="<?= sanitize($doc['available_days']) ?>"
                                                data-fee="<?= (float)$doc['consultation_fee'] ?>">
                                                Dr. <?= sanitize($doc['name']) ?> (<?= sanitize($doc['specialization']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <div class="mt-2 d-flex justify-content-between">
                                        <small id="availableDaysBadge" class="badge badge-info p-2 d-none"></small>
                                        <small id="consultationFeeBadge" class="badge badge-success p-2 d-none"></small>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="apptDate"><i class="fas fa-calendar-day mr-1"></i> Appointment Date</label>
                                    <input type="date"
                                        name="appt_date"
                                        id="apptDate"
                                        min="<?= date('Y-m-d') ?>"
                                        class="form-control"
                                        required>
                                    <span id="dateValidationError" class="text-danger small font-weight-bold d-none mt-1"></span>
                                </div>

                                <div class="form-group">
                                    <label for="apptTime"><i class="fas fa-clock mr-1"></i> Appointment Slot Time</label>
                                    <select name="appt_time" id="apptTime" class="form-control custom-select" required>
                                        <option value="">-- Select Time Slot --</option>
                                        <?php for ($h = 9; $h <= 16; $h++): ?>
                                            <option value="<?= sprintf('%02d:00', $h) ?>"><?= sprintf('%02d:00', $h) ?></option>
                                            <option value="<?= sprintf('%02d:30', $h) ?>"><?= sprintf('%02d:30', $h) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="reason"><i class="fas fa-notes-medical mr-1"></i> Chief Complaint / Booking Reason</label>
                                    <input type="text"
                                        name="reason"
                                        id="reason"
                                        class="form-control"
                                        placeholder="Briefly state your symptoms or medical concern (Optional)"
                                        maxlength="255">
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light">
                                <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-primary shadow-sm px-4">
                                    <i class="fas fa-check-circle mr-1"></i> Confirm Booking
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
        const doctorSelect = document.getElementById('doctorSelect');
        const apptDate = document.getElementById('apptDate');
        const submitBtn = document.getElementById('submitBtn');
        const availableDaysBadge = document.getElementById('availableDaysBadge');
        const consultationFeeBadge = document.getElementById('consultationFeeBadge');
        const dateValidationError = document.getElementById('dateValidationError');

        const daysMapping = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        function validateDoctorSchedule() {
            const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];

            if (!doctorSelect.value || !selectedOption) {
                availableDaysBadge.classList.add('d-none');
                consultationFeeBadge.classList.add('d-none');
                return true;
            }
            const availableDaysStr = selectedOption.getAttribute('data-days') || '';
            const consultationFee = selectedOption.getAttribute('data-fee') || '0';

            availableDaysBadge.innerHTML = '<i class="fas fa-business-time mr-1"></i> Schedule: ' + availableDaysStr;
            availableDaysBadge.classList.remove('d-none');

            consultationFeeBadge.innerHTML = '<i class="fas fa-money-bill-wave mr-1"></i> Session Fee: $' + parseFloat(consultationFee).toFixed(2);
            consultationFeeBadge.classList.remove('d-none');

            if (apptDate.value) {
                const chosenDate = new Date(apptDate.value + 'T12:00:00');
                const dayIndex = chosenDate.getDay();
                const dayNameAbbr = daysMapping[dayIndex];

                const activeWorkingDays = availableDaysStr.split(',');

                if (!activeWorkingDays.includes(dayNameAbbr)) {
                    dateValidationError.innerHTML = `<i class="fas fa-exclamation-circle mr-1"></i> Dr. is not available on <strong>${dayNameAbbr}</strong>. Allowed schedule: [${availableDaysStr}]`;
                    dateValidationError.classList.remove('d-none');
                    apptDate.classList.add('is-invalid');
                    submitBtn.disabled = true;
                    return false;
                }
            }

            dateValidationError.classList.add('d-none');
            apptDate.classList.remove('is-invalid');
            submitBtn.disabled = false;
            return true;
        }

        doctorSelect.addEventListener('change', validateDoctorSchedule);
        apptDate.addEventListener('change', validateDoctorSchedule);
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>