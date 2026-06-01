<?php

declare(strict_types=1);

/**
 * @var array $appt
 * @var array $logs
 * @var int $apptNumber
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin', 'doctor', 'patient');
$role = Auth::role();

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-file-medical text-info mr-2"></i>Appointment File #<?= (int)$apptNumber ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
                render_flash_alerts('warning');
                render_flash_alerts('info');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            } ?>

            <div class="row">
                <div class="col-md-7">
                    <div class="card card-info card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Core Specification</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped m-0">
                                <tr>
                                    <th style="width: 30%"><i class="fas fa-user text-muted mr-1"></i> Patient Name</th>
                                    <td><?= sanitize($appt['patient_name']) ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-user-md text-muted mr-1"></i> Assigned Doctor</th>
                                    <td>Dr. <?= sanitize($appt['doctor_name']) ?> <span class="badge badge-light text-secondary border ml-1"><?= sanitize($appt['specialization_name']) ?></span></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-calendar-alt text-muted mr-1"></i> Date</th>
                                    <td><?= formatDate($appt['appt_date']) ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-clock text-muted mr-1"></i> Time Slot</th>
                                    <td><?= formatTime($appt['appt_time']) ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-toggle-on text-muted mr-1"></i> Lifecycle Status</th>
                                    <td>
                                        <?php
                                        $statusColors = ['pending' => 'badge-warning', 'confirmed' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                                        $colorClass = $statusColors[$appt['status']] ?? 'badge-secondary';
                                        ?>
                                        <span class="badge <?= $colorClass ?> p-2 text-uppercase shadow-sm"><?= sanitize($appt['status']) ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-comment-medical text-muted mr-1"></i> Booking Reason</th>
                                    <td><?= sanitize($appt['reason'] ?? 'No reasons provided.') ?></td>
                                </tr>
                                <?php if (!empty($appt['doctor_notes'])): ?>
                                    <tr>
                                        <th><i class="fas fa-clipboard text-muted mr-1"></i> Clinical Notes</th>
                                        <td class="bg-light text-dark font-italic"><?= nl2br(sanitize($appt['doctor_notes'])) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($appt['cancellation_reason'])): ?>
                                    <tr class="table-danger">
                                        <th><i class="fas fa-window-close mr-1"></i> Cancellation Reason</th>
                                        <td class="font-weight-bold"><?= sanitize($appt['cancellation_reason']) ?></td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">

                    <?php if (($role === 'doctor' || $role === 'admin') && $appt['status'] !== 'completed' && $appt['status'] !== 'cancelled'): ?>
                        <div class="card card-warning card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Transition State Action</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="<?= BASE_URL ?>?page=appointments&action=updateStatus" id="statusTransitionForm">
                                    <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                    <input type="hidden" name="id" value="<?= (int)$appt['id'] ?>">

                                    <?php
                                    $transitions = [
                                        'pending'   => ['confirmed', 'cancelled'],
                                        'confirmed' => ['completed', 'cancelled']
                                    ];
                                    $availableStates = $transitions[$appt['status']] ?? [];
                                    ?>

                                    <div class="form-group">
                                        <label for="statusSelect">Target Status</label>
                                        <select name="status" id="statusSelect" class="form-control custom-select" required>
                                            <option value="">-- Choose New Status --</option>
                                            <?php foreach ($availableStates as $st): ?>
                                                <option value="<?= $st ?>"><?= ucfirst($st) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group" id="regularNotesWrapper">
                                        <label for="doctorNotes">Doctor Checkup Notes</label>
                                        <input type="text" name="notes" id="doctorNotes" class="form-control" placeholder="Add clinical checkup notes...">
                                    </div>

                                    <div class="form-group d-none" id="cancellationReasonWrapper">
                                        <label for="cancellationReason" class="text-danger">Cancellation Reason <span class="text-xs font-weight-bold">(Strictly Required)</span></label>
                                        <textarea name="cancellation_reason" id="cancellationReason" class="form-control border-danger" rows="3" placeholder="Please state the strict reason for cancelling this appointment (Minimum 10 characters required)..." minlength="10"></textarea>
                                        <span id="cancellationErrorMsg" class="text-danger small font-weight-bold d-none mt-1">Reason must be at least 10 characters long.</span>
                                    </div>

                                    <button type="submit" id="transitionSubmitBtn" class="btn btn-warning btn-block font-weight-bold shadow-sm">
                                        <i class="fas fa-sync-alt mr-1"></i> Update Appointment Lifecycle
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($appt['status'] === 'completed'): ?>
                        <div class="card card-success card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-capsules mr-1"></i> Medical Prescription Records</h3>
                            </div>
                            <div class="card-body">
                                <?php
                                $prescModel = new PrescriptionModel();
                                $presc = $prescModel->findByAppointmentId((int)$appt['id']);
                                ?>

                                <?php if ($presc): ?>
                                    <div class="bg-light p-3 rounded border mb-2">
                                        <p class="mb-1"><strong><i class="fas fa-diagnoses text-muted mr-1"></i> Diagnosis:</strong></p>
                                        <div class="bg-white p-2 rounded border font-italic mb-3"><?= sanitize($presc['diagnosis']) ?></div>

                                        <p class="mb-1"><strong><i class="fas fa-pills text-muted mr-1"></i> Prescribed Medications:</strong></p>
                                        <div class="bg-white p-2 rounded border font-italic mb-3"><?= sanitize($presc['medications']) ?></div>

                                        <?php if (!empty($presc['notes'])): ?>
                                            <p class="mb-1"><strong><i class="fas fa-sticky-note text-muted mr-1"></i> Special Instructions:</strong></p>
                                            <div class="bg-white p-2 rounded border font-italic mb-3"><?= sanitize($presc['notes']) ?></div>
                                        <?php endif; ?>

                                        <?php if (!empty($presc['file_path']) && $role !== 'admin'): ?>
                                            <a href="<?= BASE_URL ?>?page=prescriptions&action=download&id=<?= (int)$presc['id'] ?>" class="btn btn-block btn-info shadow-sm">
                                                <i class="fas fa-cloud-download-alt mr-1"></i> Securely Download Prescription PDF
                                            </a>
                                        <?php elseif ($role === 'admin'): ?>
                                            <span class="badge badge-warning d-block p-2 border"><i class="fas fa-lock mr-1"></i> Confidential Content: Administrative PDF Download Restricted.</span>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ($role === 'doctor'): ?>
                                    <div class="text-center py-3">
                                        <p class="text-muted small mb-3">No medical prescription issued for this completed session yet.</p>
                                        <a href="<?= BASE_URL ?>?page=prescriptions&action=add&appointment_id=<?= (int)$appt['id'] ?>" class="btn btn-success shadow-sm px-4">
                                            <i class="fas fa-plus-circle mr-1"></i> Create Prescription Now
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-2">
                                        <span class="text-muted font-italic small">Prescription records processing on archive...</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-secondary btn-block shadow-sm">
                        <i class="fas fa-chevron-circle-left mr-1"></i> Back to Appointments Directory
                    </a>

                    <?php if ($role === 'admin' && !empty($logs)): ?>
                        <div class="card card-dark card-outline shadow-sm mt-3">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-history mr-1"></i> Audit Logs</h3>
                            </div>
                            <div class="card-body p-0 table-responsive">
                                <table class="table table-hover table-sm m-0 text-sm">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Date/Time</th>
                                            <th>Changed By</th>
                                            <th>Transition</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td><?= sanitize($log['changed_at'] ?? '') ?></td>
                                                <td><?= sanitize($log['changed_by_name'] ?? '') ?> (<?= sanitize($log['changed_by_role'] ?? '') ?>)</td>
                                                <td>
                                                    <span class="badge badge-secondary"><?= sanitize($log['old_status'] ?? '') ?></span>
                                                    <i class="fas fa-arrow-right text-muted mx-1 text-xs"></i>
                                                    <span class="badge badge-primary"><?= sanitize($log['new_status'] ?? '') ?></span>
                                                </td>
                                                <td class="text-muted font-italic"><?= sanitize($log['note'] ?? '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('statusSelect');
        const regularNotesWrapper = document.getElementById('regularNotesWrapper');
        const cancellationReasonWrapper = document.getElementById('cancellationReasonWrapper');
        const cancellationReason = document.getElementById('cancellationReason');
        const statusTransitionForm = document.getElementById('statusTransitionForm');
        const cancellationErrorMsg = document.getElementById('cancellationErrorMsg');
        const transitionSubmitBtn = document.getElementById('transitionSubmitBtn');

        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                if (this.value === 'cancelled') {
                    regularNotesWrapper.classList.add('d-none');
                    cancellationReasonWrapper.classList.remove('d-none');
                    cancellationReason.required = true;

                    transitionSubmitBtn.classList.remove('btn-warning');
                    transitionSubmitBtn.classList.add('btn-danger');
                } else {
                    regularNotesWrapper.classList.remove('d-none');
                    cancellationReasonWrapper.classList.add('d-none');
                    cancellationReason.required = false;
                    cancellationReason.value = '';
                    cancellationErrorMsg.classList.add('d-none');
                    cancellationReason.classList.remove('is-invalid');

                    transitionSubmitBtn.classList.remove('btn-danger');
                    transitionSubmitBtn.classList.add('btn-warning');
                }
            });

            statusTransitionForm.addEventListener('submit', function(e) {
                if (statusSelect.value === 'cancelled') {
                    const reasonLength = cancellationReason.value.trim().length;
                    if (reasonLength < 10) {
                        e.preventDefault();
                        cancellationReason.classList.add('is-invalid');
                        cancellationErrorMsg.classList.remove('d-none');
                        cancellationReason.focus();
                        return false;
                    }
                }
                return true;
            });
        }
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>