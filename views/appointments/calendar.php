<?php

declare(strict_types=1);

/**
 * @var array $appointments
 */

$weekOffset = (int)($_GET['week'] ?? 0);
$monday = new DateTime();
$monday->setISODate((int)$monday->format('o'), (int)$monday->format('W') + $weekOffset, 1);
$dates = [];
for ($i = 0; $i < 7; $i++) {
    $date = clone $monday;
    $date->modify("+$i days");
    $dates[] = $date;
}

$appointmentsByDate = [];
foreach ($appointments as $appt) {
    $appointmentsByDate[$appt['appt_date']][] = $appt;
}
?>

<div class="card card-outline card-primary shadow-sm">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h3 class="card-title m-0">
            <i class="fas fa-calendar-week mr-1 text-primary"></i>
            Week of <?= $dates[0]->format('M d, Y') ?> - <?= $dates[6]->format('M d, Y') ?>
        </h3>
        <div>
            <a href="<?= BASE_URL ?>?page=appointments&week=<?= $weekOffset - 1 ?>" class="btn btn-sm btn-secondary"><i class="fas fa-chevron-left"></i> Previous Week</a>
            <?php if ($weekOffset !== 0): ?>
                <a href="<?= BASE_URL ?>?page=appointments&week=0" class="btn btn-sm btn-primary">Current Week</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>?page=appointments&week=<?= $weekOffset + 1 ?>" class="btn btn-sm btn-secondary">Next Week <i class="fas fa-chevron-right"></i></a>
        </div>
    </div>

    <div class="card-body p-0 table-responsive">
        <table class="table table-bordered table-striped m-0 text-center" style="table-layout: fixed; min-width: 1000px;">
            <thead class="thead-dark">
                <tr>
                    <?php foreach ($dates as $date): ?>
                        <th class="<?= $date->format('Y-m-d') === date('Y-m-d') ? 'bg-primary text-white' : '' ?>">
                            <?= $date->format('l') ?><br>
                            <small class="font-weight-normal"><?= $date->format('M d') ?></small>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <?php foreach ($dates as $date): ?>
                        <td class="align-top p-2" style="min-height: 200px;">
                            <?php
                            $dateStr = $date->format('Y-m-d');
                            $dayAppts = $appointmentsByDate[$dateStr] ?? [];
                            ?>

                            <?php if (empty($dayAppts)): ?>
                                <span class="text-muted text-sm font-italic">No Appointments</span>
                            <?php else: ?>
                                <?php foreach ($dayAppts as $appt): ?>
                                    <?php
                                    $statusColors = [
                                        'pending'   => 'warning',
                                        'confirmed' => 'info',
                                        'completed' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $color = $statusColors[$appt['status']] ?? 'secondary';
                                    ?>
                                    <div class="card bg-<?= $color ?> text-white text-left mb-2 shadow-sm" style="font-size: 0.85rem;">
                                        <div class="card-body p-2">
                                            <strong><i class="fas fa-clock mr-1"></i><?= formatTime($appt['appt_time']) ?></strong><br>
                                            <i class="fas fa-user mr-1"></i><?= sanitize($appt['patient_name']) ?><br>
                                            <div class="mt-1">
                                                <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= (int)$appt['id'] ?>" class="btn btn-xs btn-light btn-block text-dark mt-1">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>