<?php

declare(strict_types=1);

/**
 * @var array $activeAppts
 * @var int $totalCompleted
 * @var int $totalPrescriptions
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
                    <h1><i class="fas fa-heartbeat text-warning mr-2"></i>Patient Clinical Dashboard</h1>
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
                render_flash_alerts('info');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            }
            ?>

            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-warning shadow-sm">
                        <div class="inner text-white">
                            <h3><?= (int)count($activeAppts) ?></h3>
                            <p>Active Appointments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments&status=pending" class="small-box-footer text-white">Track Progress <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success shadow-sm">
                        <div class="inner">
                            <h3><?= (int)$totalCompleted ?></h3>
                            <p>Completed Sessions</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments&status=completed" class="small-box-footer">View Medical History <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3><?= (int)$totalPrescriptions ?></h3>
                            <p>Issued Prescriptions</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-prescription"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=prescriptions&action=my" class="small-box-footer">Download PDFs <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-warning shadow-sm mt-3">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title font-weight-bold m-0 text-warning">
                        <i class="fas fa-hourglass-half mr-1"></i> Your Upcoming Scheduled Appointments Queue
                    </h5>
                    <div class="card-tools ml-auto">
                        <a href="<?= BASE_URL ?>?page=appointments&action=book" class="btn btn-xs btn-warning font-weight-bold px-3 shadow-sm">
                            <i class="fas fa-plus-circle mr-1"></i> Book Appointment
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 20%;"><i class="fas fa-calendar-day text-muted mr-1"></i> Date</th>
                                <th style="width: 15%;"><i class="fas fa-clock text-muted mr-1"></i> Time Slot</th>
                                <th><i class="fas fa-user-md text-muted mr-1"></i> Consultant Doctor</th>
                                <th style="width: 20%;"><i class="fas fa-shield-alt text-muted mr-1"></i> Lifecycle Status</th>
                                <th class="text-center" style="width: 15%;"><i class="fas fa-tools text-muted mr-1"></i> Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($activeAppts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted bg-white">
                                        <i class="fas fa-calendar-times fa-3x d-block mb-3 text-light"></i>
                                        <span class="font-weight-bold d-block text-secondary">No Upcoming Appointments Scheduled.</span>
                                        <small class="text-xs text-muted">Need a clinical checkup? Click the button above to secure a live session slot now.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($activeAppts as $appt): ?>
                                    <tr>
                                        <td class="font-weight-bold text-dark"><?= formatDate($appt['appt_date']) ?></td>
                                        <td class="text-secondary font-weight-bold"><?= formatTime($appt['appt_time']) ?></td>
                                        <td>Dr. <?= sanitize($appt['doctor_name']) ?></td>
                                        <td>
                                            <?php

                                            $statusColors = ['pending' => 'badge-warning', 'confirmed' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                                            $badgeClass = $statusColors[$appt['status']] ?? 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase text-xs shadow-xs"><?= sanitize($appt['status']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= (int)$appt['id'] ?>"
                                                class="btn btn-sm btn-info px-3 shadow-sm"
                                                title="Open Comprehensive Appointment File">
                                                <i class="fas fa-folder-open mr-1"></i> Open File
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white text-right py-2">
                    <small class="text-muted text-xs font-italic">ClinicDesk Safe Healthcare Infrastructure &copy; 2026</small>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>