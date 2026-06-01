<?php

declare(strict_types=1);

/**
 * @var array $roleStats
 * @var int $todayAppt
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
                    <h1><i class="fas fa-tachometer-alt text-primary mr-2"></i>Admin Management Dashboard</h1>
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
                <?php
                $colors = ['admin' => 'bg-info', 'doctor' => 'bg-success', 'patient' => 'bg-warning'];
                $icons = ['admin' => 'fa-user-shield', 'doctor' => 'fa-user-md', 'patient' => 'fa-user-injured'];

                foreach ($roleStats as $stat):
                    $role = $stat['role'];
                ?>
                    <div class="col-lg-3 col-6">
                        <div class="small-box <?= $colors[$role] ?? 'bg-secondary' ?> shadow-sm">
                            <div class="inner">
                                <h3><?= (int)$stat['total'] ?></h3>
                                <p><?= ucfirst($role) ?>s Registered</p>
                            </div>
                            <div class="icon">
                                <i class="fas <?= $icons[$role] ?? 'fa-user' ?>"></i>
                            </div>
                            <a href="<?= BASE_URL ?>?page=users&role=<?= $role ?>" class="small-box-footer">Manage Users <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-purple shadow-sm">
                        <div class="inner">
                            <h3><?= (int)($pendingRequestsCount ?? 0) ?></h3>
                            <p>Pending Account Requests</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=users&action=pending_requests" class="small-box-footer">Review Requests <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="small-box bg-danger shadow-sm mb-3">
                        <div class="inner">
                            <h3><?= (int)$todayAppt ?></h3>
                            <p>Appointments Scheduled Today</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <a href="<?= BASE_URL ?>?page=appointments&date_from=<?= date('Y-m-d') ?>&date_to=<?= date('Y-m-d') ?>" class="small-box-footer">View Today <i class="fas fa-arrow-circle-right"></i></a>
                    </div>

                    <div class="card card-outline card-secondary shadow-sm">
                        <div class="card-header p-2">
                            <h5 class="card-title m-0 text-sm font-weight-bold"><i class="fas fa-chart-pie mr-1 text-secondary"></i> Weekly Breakdown by Status</h5>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-sm table-striped m-0">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th class="text-center" style="width: 80px;">Volume</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($weekStats)): ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted small py-2">No data logged this week.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($weekStats as $ws): ?>
                                            <tr>
                                                <td class="text-capitalize"><?= sanitize($ws['status']) ?></td>
                                                <td class="text-center"><span class="badge badge-pill badge-secondary"><?= (int)$ws['total'] ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-outline card-primary shadow-sm">
                        <div class="card-header">
                            <h5 class="card-title font-weight-bold"><i class="fas fa-chart-line text-primary mr-1"></i> 14-Day Appointment Load Trends</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart">
                                <canvas id="loadTrendChart" style="min-height: 220px; height: 220px; max-height: 220px; max-width: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-info shadow-sm mt-2">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold"><i class="fas fa-history text-info mr-1"></i> Recent 5 System Activity Appointments</h5>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover m-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Patient Name</th>
                                <th>Assigned Doctor</th>
                                <th>Appointment Date</th>
                                <th>Lifecycle Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentAppt)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No recent transaction records detected.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentAppt as $ra): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= sanitize($ra['patient_name']) ?></td>
                                        <td>Dr. <?= sanitize($ra['doctor_name']) ?></td>
                                        <td><?= formatDate($ra['appt_date']) ?></td>
                                        <td>
                                            <?php
                                            $statusColors = ['pending' => 'badge-warning', 'confirmed' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                                            $badgeClass = $statusColors[$ra['status']] ?? 'badge-secondary';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> px-2 py-1 text-uppercase text-xs"><?= sanitize($ra['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>

<script src="<?= BASE_URL ?>public/assets/adminlte/plugins/chart.js/Chart.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rawChartData = <?= $chartJson ?? '[]' ?>;

        const chartLabels = rawChartData.map(item => {
            const date = new Date(item.appt_date);
            return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            });
        });

        const chartValues = rawChartData.map(item => parseInt(item.total));

        const ctx = document.getElementById('loadTrendChart').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Appointments Volume',
                    data: chartValues,
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    borderColor: '#007bff',
                    borderWidth: 2,
                    pointBackgroundColor: '#007bff',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>