<?php

declare(strict_types=1);

/**
 * @var array $appointments
 * @var array $doctors
 */

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('admin');

$pageTitle = "Management & Analytical Reports";

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';

$exportParams = $_GET;
unset($exportParams['page'], $exportParams['p']);
$exportQueryString = http_build_query($exportParams);

$totalFiltered = count($appointments);
$completedCount = 0;
$cancelledCount = 0;

foreach ($appointments as $appt) {
    if ($appt['status'] === 'completed') $completedCount++;
    if ($appt['status'] === 'cancelled') $cancelledCount++;
}
$completionRate = $totalFiltered > 0 ? round(($completedCount / $totalFiltered) * 100) : 0;
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-chart-pie text-indigo mr-2"></i>System Analytical Reports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Operational Reports</li>
                    </ol>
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
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-left border-indigo">
                        <span class="info-box-icon bg-indigo"><i class="fas fa-calendar-check"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted text-sm font-weight-bold">Matched Appointments</span>
                            <span class="info-box-number text-lg text-dark"><?= $totalFiltered ?> <small class="text-muted font-weight-normal">Sessions</small></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-left border-success">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-double"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted text-sm font-weight-bold">Completed Ratio</span>
                            <span class="info-box-number text-lg text-success"><?= $completedCount ?> <small class="text-muted font-weight-normal">(<?= $completionRate ?>%)</small></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="info-box shadow-sm border-left border-danger">
                        <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text text-muted text-sm font-weight-bold">Cancelled Sessions</span>
                            <span class="info-box-number text-lg text-danger"><?= $cancelledCount ?> <small class="text-muted font-weight-normal">Logs</small></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-indigo shadow-sm mt-2">
                <div class="card-header bg-light">
                    <form id="reportFilterForm" method="GET" action="<?= BASE_URL ?>" class="form-inline row gy-2 gx-3 align-items-center w-100 m-0">
                        <input type="hidden" name="page" value="reports">

                        <div class="form-group my-1 mr-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text bg-white text-muted">From</span></div>
                                <input type="date" id="date_from" name="date_from" class="form-control form-control-sm font-weight-bold" value="<?= sanitize($_GET['date_from'] ?? date('Y-m-01')) ?>" required>
                            </div>
                        </div>

                        <div class="form-group my-1 mr-2">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text bg-white text-muted">To</span></div>
                                <input type="date" id="date_to" name="date_to" class="form-control form-control-sm font-weight-bold" value="<?= sanitize($_GET['date_to'] ?? date('Y-m-d')) ?>" required>
                            </div>
                        </div>

                        <div class="form-group my-1 mr-2">
                            <select name="doctor_id" class="form-control custom-select custom-select-sm select-clean">
                                <option value="">All Practicing Doctors</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?= (int)$doc['id'] ?>" <?= ($_GET['doctor_id'] ?? '') == $doc['id'] ? 'selected' : '' ?>>
                                        Dr. <?= sanitize($doc['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group my-1 mr-3">
                            <select name="status" class="form-control custom-select custom-select-sm select-clean">
                                <option value="">All Statuses</option>
                                <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= ($_GET['status'] ?? '') === $st ? 'selected' : '' ?>>
                                        <?= ucfirst($st) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group my-1 ml-auto d-flex">
                            <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm mr-2" title="Query Database">
                                <i class="fas fa-search mr-1"></i> Generate Report
                            </button>
                            <a href="<?= BASE_URL ?>?page=reports&export=csv&<?= $exportQueryString ?>" class="btn btn-sm btn-success px-3 shadow-sm font-weight-bold" title="Securely Export Filtered Dataset to CSV">
                                <i class="fas fa-file-csv mr-1"></i> Export Dataset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th>Patient Full Name</th>
                                <th>Assigned Doctor</th>
                                <th>Medical Specialization</th>
                                <th>Appointment Date</th>
                                <th>Time Slot</th>
                                <th>Lifecycle Status</th>
                                <th>Booking Reason / Chief Complaint</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted bg-white">
                                        <i class="fas fa-folder-open fa-3x d-block mb-3 text-light"></i>
                                        <span class="font-weight-bold d-block text-secondary">No Records Found matching Selected Constraints.</span>
                                        <small class="text-xs text-muted">Adjust your date query boundaries or select another target doctor profile to populate logs.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $a): ?>
                                    <tr>
                                        <td class="font-weight-bold text-dark"><?= sanitize($a['patient_name']) ?></td>
                                        <td>Dr. <?= sanitize($a['doctor_name']) ?></td>
                                        <td><span class="badge badge-light border text-secondary px-2 py-1"><?= sanitize($a['specialization_name']) ?></span></td>

                                        <td><?= formatDate($a['appt_date']) ?></td>
                                        <td><?= formatTime($a['appt_time']) ?></td>

                                        <td>
                                            <?php
                                            $statusColors = ['pending' => 'badge-warning', 'confirmed' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                                            $badgeClass = $statusColors[$a['status']] ?? 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase text-xs shadow-2xs"><?= sanitize($a['status']) ?></span>
                                        </td>

                                        <td class="text-wrap font-italic text-muted text-sm" style="max-width: 250px;"><?= sanitize($a['reason'] ?? 'N/A') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer clearfix bg-white border-top">
                    <?php if (isset($paginator) && $paginator->getTotalPages() > 1): ?>
                        <?= $paginator->renderLinks('reports'); ?>
                    <?php else: ?>
                        <small class="text-muted text-xs font-italic">Displaying all matching records dynamically computed within this temporal scope.</small>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<style>
    .select-clean {
        min-width: 160px;
    }

    .text-wrap {
        white-space: normal !important;
    }
</style>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>