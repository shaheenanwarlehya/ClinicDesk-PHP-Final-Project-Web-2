<?php

declare(strict_types=1);

/**
 * @var int $totalMonth
 * @var int $pending
 * @var int $completed
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('doctor');

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user-md text-success mr-2"></i>Doctor Command Cockpit</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php if (function_exists('render_flash_alerts')) {
                render_flash_alerts('error');
                render_flash_alerts('success');
            } else {
                require_once __DIR__ . '/../partials/alerts.php';
            } ?>

            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3><?= (int)$totalMonth ?></h3>
                            <p>Total Month Load</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments" class="small-box-footer">View Full Schedule <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-warning shadow-sm">
                        <div class="inner">
                            <h3><?= (int)$pending ?></h3>
                            <p>Pending Confirmations</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments&status=pending" class="small-box-footer">Review Pending <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success shadow-sm">
                        <div class="inner">
                            <h3><?= (int)$completed ?></h3>
                            <p>Completed Treatments</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments&status=completed" class="small-box-footer">History Archive <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-success shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title font-weight-bold m-0 text-success">
                        <i class="fas fa-user-clock mr-1"></i> Today's Live Clinical Appointments Queue
                    </h5>
                    <div class="card-tools">
                        <span class="badge badge-success p-2 text-xs"><?= date('Y-m-d') ?></span>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 15%"><i class="fas fa-clock text-muted mr-1"></i> Time Slot</th>
                                <th><i class="fas fa-user text-muted mr-1"></i> Patient Full Name</th>
                                <th style="width: 20%"><i class="fas fa-heartbeat text-muted mr-1"></i> Lifecycle Status</th>
                                <th class="text-center" style="width: 15%"><i class="fas fa-eye text-muted mr-1"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($todayAppts)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted bg-white">
                                        <i class="fas fa-notes-medical fa-3x d-block mb-3 text-light"></i>
                                        <span class="font-weight-bold d-block">No Appointments Scheduled for Today.</span>
                                        <small class="text-xs text-muted">Enjoy your day or check the general schedule for upcoming shifts.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($todayAppts as $appt): ?>
                                    <tr>
                                        <td class="font-weight-bold text-secondary"><?= formatTime($appt['appt_time']) ?></td>
                                        <td class="font-weight-bold text-dark"><?= sanitize($appt['patient_name']) ?></td>
                                        <td>
                                            <?php

                                            $statusColors = ['pending' => 'badge-warning', 'confirmed' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                                            $badgeClass = $statusColors[$appt['status']] ?? 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase text-xs shadow-xs"><?= sanitize($appt['status']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= (int)$appt['id'] ?>"
                                                class="btn btn-sm btn-primary shadow-sm px-3"
                                                title="View & Process Session File">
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
                    <small class="text-muted text-xs font-italic">ClinicDesk Automated Queue Management System &copy; 2026</small>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>