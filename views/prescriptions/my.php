<?php

declare(strict_types=1);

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
                    <h1><i class="fas fa-file-prescription text-info mr-2"></i>My Medical Prescriptions</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active">Prescriptions</li>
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

            <div class="card card-outline card-info shadow-sm">
                <div class="card-header bg-light">
                    <h3 class="card-title text-muted text-sm font-weight-bold">
                        <i class="fas fa-history mr-1"></i> Historical Medical Records & Treatment Plans
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-hover table-head-fixed m-0 text-nowrap">
                        <thead class="thead-light">
                            <tr>
                                <th><i class="fas fa-user-md text-muted mr-1"></i> Prescribing Doctor</th>
                                <th><i class="fas fa-calendar-day text-muted mr-1"></i> Consultation Date</th>
                                <th><i class="fas fa-diagnoses text-muted mr-1"></i> Clinical Diagnosis Summary</th>
                                <th class="text-center" style="width: 180px;"><i class="fas fa-cogs text-muted mr-1"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($prescriptions)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted bg-white">
                                        <i class="fas fa-capsules fa-3x d-block mb-3 text-light"></i>
                                        <span class="font-weight-bold d-block text-secondary">No Prescriptions Issued Yet.</span>
                                        <small class="text-xs text-muted">Your official medical prescriptions and files will be archived here once issued by your doctor.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($prescriptions as $presc): ?>
                                    <tr>
                                        <td class="font-weight-bold text-dark">Dr. <?= sanitize($presc['doctor_name']) ?></td>

                                        <td><?= formatDate($presc['appt_date']) ?></td>

                                        <td class="font-italic text-secondary">
                                            <?php
                                            $cleanDiagnosis = sanitize($presc['diagnosis']);
                                            if (mb_strlen($cleanDiagnosis, 'UTF-8') > 50) {
                                                echo mb_substr($cleanDiagnosis, 0, 50, 'UTF-8') . '...';
                                            } else {
                                                echo $cleanDiagnosis;
                                            }
                                            ?>
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= (int)$presc['appointment_id'] ?>"
                                                    class="btn btn-sm btn-primary mr-2 shadow-sm"
                                                    title="Open Full Appointment File & Medications text">
                                                    <i class="fas fa-folder-open mr-1"></i> View File
                                                </a>

                                                <?php if (!empty($presc['file_path'])): ?>
                                                    <a href="<?= BASE_URL ?>?page=prescriptions&action=download&id=<?= (int)$presc['id'] ?>"
                                                        class="btn btn-sm btn-info shadow-sm"
                                                        title="Download Document Attachment (PDF)">
                                                        <i class="fas fa-cloud-download-alt"></i> PDF
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge badge-light border text-muted px-2 py-1 text-xs" title="No attached scanned file"><i class="fas fa-times-circle text-xs mr-1"></i> No PDF</span>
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
                    <?php if (isset($paginator) && $paginator->getTotalPages() > 1): ?>
                        <?= $paginator->renderLinks('prescriptions'); ?>
                    <?php else: ?>
                        <small class="text-muted text-xs font-italic">Displaying all archived prescriptions records natively.</small>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>