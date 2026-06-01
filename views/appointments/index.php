<?php

declare(strict_types=1);

/**
 * @var array $appointments
 * @var array $doctors
 * @var Paginator $paginator
 */

require_once __DIR__ . '/../../core/Auth.php';
Auth::requireRole('admin', 'doctor', 'patient');
$role = Auth::role();

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';

$headingMap = [
    'admin'   => 'All Appointments',
    'doctor'  => 'My Schedule',
    'patient' => 'My Appointments',
];
$pageHeading = $headingMap[$role] ?? 'Appointments';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1><i class="fas fa-calendar-check text-primary mr-2"></i><?= htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
                <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                    <?php if ($role === 'patient'): ?>
                        <a href="<?= BASE_URL ?>?page=appointments&action=book" class="btn btn-primary shadow-sm">
                            <i class="fas fa-plus-circle mr-1"></i> Book New Appointment
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php

            if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
                render_flash_alerts('warning');
                render_flash_alerts('info');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            }
            ?>

            <?php if ($role === 'doctor' && isset($doctorStats)): ?>
                <div class="row mb-4">
                    <div class="col-md-4 col-sm-6 col-12">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-warning text-white"><i class="fas fa-hourglass-half"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pending Confirmations</span>
                                <span class="info-box-number"><?= (int)$doctorStats['pending_confirmations'] ?></span>
                                <a href="<?= BASE_URL ?>?page=appointments&view=list&status=pending" class="text-warning text-sm font-weight-bold mt-1">View Pending <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-12">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-success text-white"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Completed Treatments</span>
                                <span class="info-box-number"><?= (int)$doctorStats['completed_treatments'] ?></span>
                                <a href="<?= BASE_URL ?>?page=appointments&view=list&status=completed" class="text-success text-sm font-weight-bold mt-1">View Completed <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-12">
                        <div class="info-box shadow-sm">
                            <span class="info-box-icon bg-info text-white"><i class="fas fa-calendar-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Month Load</span>
                                <span class="info-box-number"><?= (int)$doctorStats['total_month_load'] ?></span>
                                <a href="<?= BASE_URL ?>?page=appointments&view=calendar" class="text-info text-sm font-weight-bold mt-1">View Calendar <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3 d-flex justify-content-end">
                    <div class="btn-group shadow-sm">
                        <a href="<?= BASE_URL ?>?page=appointments&view=calendar" class="btn btn-sm <?= ($useCalendarView ?? true) ? 'btn-primary font-weight-bold' : 'btn-default bg-white text-muted' ?>">
                            <i class="fas fa-calendar-week mr-1"></i> Weekly Calendar
                        </a>
                        <a href="<?= BASE_URL ?>?page=appointments&view=list" class="btn btn-sm <?= !($useCalendarView ?? true) ? 'btn-primary font-weight-bold' : 'btn-default bg-white text-muted' ?>">
                            <i class="fas fa-list mr-1"></i> All Appointments List
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (($useCalendarView ?? false)): ?>
                <?php require_once __DIR__ . '/calendar.php'; ?>
            <?php else: ?>
                <div class="card card-outline card-primary shadow-sm">

                    <div class="card-header bg-light">
                        <form method="GET" action="<?= BASE_URL ?>" class="form-inline row gy-2 gx-3 align-items-center">
                            <input type="hidden" name="page" value="appointments">
                            <?php if ($role === 'doctor'): ?>
                                <input type="hidden" name="view" value="list">
                            <?php endif; ?>

                            <?php if ($role === 'admin'): ?>

                                <div class="col-auto my-1">
                                    <select name="doctor_id" class="form-control custom-select form-control-sm mr-2">
                                        <option value="">All Doctors</option>
                                        <?php foreach ($doctors as $doc): ?>
                                            <option value="<?= (int)$doc['id'] ?>" <?= ($_GET['doctor_id'] ?? '') == $doc['id'] ? 'selected' : '' ?>>
                                                Dr. <?= sanitize($doc['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-auto my-1">
                                    <div class="input-group input-group-sm mr-2">
                                        <input type="text"
                                            name="patient_search"
                                            class="form-control"
                                            placeholder="Search patient name/email..."
                                            value="<?= sanitize($_GET['patient_search'] ?? '') ?>">
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="col-auto my-1">
                                <select name="status" class="form-control custom-select form-control-sm mr-2">
                                    <option value="">All Statuses</option>
                                    <option value="pending" <?= ($_GET['status'] ?? '') === 'pending'    ? 'selected' : '' ?>>Pending</option>
                                    <option value="confirmed" <?= ($_GET['status'] ?? '') === 'confirmed'  ? 'selected' : '' ?>>Confirmed</option>
                                    <option value="completed" <?= ($_GET['status'] ?? '') === 'completed'  ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= ($_GET['status'] ?? '') === 'cancelled'  ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>

                            <div class="col-auto my-1 d-flex align-items-center">
                                <label class="sr-only">From</label>
                                <input type="date" name="date_from" class="form-control form-control-sm mr-2"
                                    value="<?= sanitize($_GET['date_from'] ?? '') ?>" title="From Date">
                                <span class="mr-2 text-muted text-xs">to</span>
                                <label class="sr-only">To</label>
                                <input type="date" name="date_to" class="form-control form-control-sm mr-2"
                                    value="<?= sanitize($_GET['date_to'] ?? '') ?>" title="To Date">
                            </div>

                            <div class="col-auto my-1">
                                <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm" title="Apply Filters">
                                    <i class="fas fa-filter mr-1"></i> Filter
                                </button>
                                <a href="<?= BASE_URL ?>?page=appointments" class="btn btn-sm btn-secondary px-2 ml-1" title="Reset All Filters">
                                    <i class="fas fa-undo"></i>
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                            <thead class="thead-light">
                                <tr>
                                    <?php if ($role !== 'patient'): ?><th><i class="fas fa-user text-muted mr-1"></i> Patient</th><?php endif; ?>
                                    <?php if ($role !== 'doctor'): ?><th><i class="fas fa-user-md text-muted mr-1"></i> Doctor</th><?php endif; ?>
                                    <th><i class="fas fa-calendar-day text-muted mr-1"></i> Date</th>
                                    <th><i class="fas fa-clock text-muted mr-1"></i> Time</th>
                                    <th><i class="fas fa-heartbeat text-muted mr-1"></i> Status</th>
                                    <th class="text-center" style="width: 120px;"><i class="fas fa-cogs text-muted mr-1"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($appointments)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-folder-open fa-2x d-block mb-2"></i> No matching appointments found.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($appointments as $appt): ?>
                                        <tr>
                                            <?php if ($role !== 'patient'): ?>
                                                <td class="font-weight-bold"><?= sanitize($appt['patient_name']) ?></td>
                                            <?php endif; ?>

                                            <?php if ($role !== 'doctor'): ?>
                                                <td>Dr. <?= sanitize($appt['doctor_name']) ?></td>
                                            <?php endif; ?>

                                            <td><?= formatDate($appt['appt_date']) ?></td>
                                            <td><?= formatTime($appt['appt_time']) ?></td>

                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'pending'   => 'badge-warning',
                                                    'confirmed' => 'badge-info',
                                                    'completed' => 'badge-success',
                                                    'cancelled' => 'badge-danger',
                                                ];
                                                $badgeClass = $statusColors[$appt['status']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?= $badgeClass ?> p-2 text-uppercase text-xs">
                                                    <?= sanitize($appt['status']) ?>
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group">

                                                    <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= (int)$appt['id'] ?>"
                                                        class="btn btn-sm btn-info mr-1 shadow-sm"
                                                        title="View Appointment Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    <?php if ($role === 'patient' && $appt['status'] === 'pending'): ?>
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>?page=appointments&action=cancel"
                                                            id="patientCancelForm_<?= (int)$appt['id'] ?>"
                                                            style="display:inline;">

                                                            <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">
                                                            <input type="hidden" name="id" value="<?= (int)$appt['id'] ?>">

                                                            <input type="hidden"
                                                                name="cancellation_reason"
                                                                id="hiddenReason_<?= (int)$appt['id'] ?>"
                                                                value="">

                                                            <button type="button"
                                                                class="btn btn-sm btn-danger shadow-sm"
                                                                onclick="interceptPatientCancellation(<?= (int)$appt['id'] ?>)"
                                                                title="Cancel This Appointment">
                                                                <i class="fas fa-times-circle"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer clearfix bg-white border-top">
                        <?= $paginator->renderLinks('appointments') ?>
                    </div>

                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
    function interceptPatientCancellation(id) {
        let reason = prompt(
            'Please provide the reason for cancelling this appointment (minimum 10 characters required):'
        );

        if (reason === null) {
            return;
        }

        if (reason.trim().length < 10) {
            alert(
                'Cancellation failed:\nThe reason must be at least 10 characters long.'
            );
            return;
        }

        document.getElementById('hiddenReason_' + id).value = reason.trim();
        document.getElementById('patientCancelForm_' + id).submit();
    }
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>