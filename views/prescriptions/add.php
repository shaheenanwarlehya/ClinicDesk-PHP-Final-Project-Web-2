<?php

declare(strict_types=1);

require_once __DIR__ . '/../../core/Auth.php';

Auth::requireRole('doctor');

$cleanApptId = htmlspecialchars((string)($apptId ?? $_GET['appointment_id'] ?? ''), ENT_QUOTES, 'UTF-8');
$pageTitle = "Issue Prescription - Appt #" . $cleanApptId;

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar.php';
require_once __DIR__ . '/../partials/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-file-medical text-primary mr-2"></i>Issue Medical Prescription</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?page=appointments">Appointments</a></li>
                        <li class="breadcrumb-item active">Add Prescription</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 mx-auto">

                    <div class="card card-primary card-outline shadow shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold text-dark">
                                <i class="fas fa-prescription text-primary mr-2"></i>
                                Prescription Specifications for Appointment #<?= $cleanApptId ?>
                            </h3>
                        </div>

                        <form action="<?= BASE_URL ?>?page=prescriptions&action=add&appointment_id=<?= $cleanApptId ?>" method="POST" enctype="multipart/form-data" id="prescriptionForm" autocomplete="off">
                            <div class="card-body">

                                <?php if (function_exists('render_flash_alerts')) {
                                    render_flash_alerts('error');
                                    render_flash_alerts('success');
                                } else {
                                    require_once __DIR__ . '/../partials/alerts.php';
                                } ?>

                                <input type="hidden" name="csrf_token" value="<?= CSRF::generateToken() ?>">

                                <input type="hidden" name="appointment_id" value="<?= $cleanApptId ?>">

                                <div class="form-group">
                                    <label for="diagnosis"><i class="fas fa-stethoscope mr-1 text-secondary"></i> Clinical Diagnosis <span class="text-danger">*</span></label>
                                    <textarea name="diagnosis"
                                        id="diagnosis"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Enter clear, detailed clinical diagnosis findings..."
                                        required><?= sanitize($_POST['diagnosis'] ?? '') ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="medications"><i class="fas fa-pills mr-1 text-secondary"></i> Medications & Precise Dosage <span class="text-danger">*</span></label>
                                    <textarea name="medications"
                                        id="medications"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Example: Amoxicillin 500mg - 3 times daily for 7 days..."
                                        required><?= sanitize($_POST['medications'] ?? '') ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-comment-medical mr-1 text-secondary"></i> Special Instructions / Dietary Restrictions</label>
                                    <textarea name="notes"
                                        id="notes"
                                        class="form-control"
                                        rows="2"
                                        placeholder="Optional lifestyle advice, food restrictions, or follow-up milestones..."><?= sanitize($_POST['notes'] ?? '') ?></textarea>
                                </div>

                                <div class="form-group border-top pt-3 mt-4">
                                    <label for="prescription_file"><i class="fas fa-file-pdf mr-1 text-danger"></i> Attach Scanned Prescription Document (PDF Official Copy)</label>

                                    <span id="fileValidationError" class="text-danger small font-weight-bold d-none mb-2 d-block">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Constraint Failed: File must be a valid PDF format and strictly less than 3MB.
                                    </span>

                                    <div class="custom-file shadow-sm rounded">
                                        <input type="file" name="prescription_file" id="prescription_file" class="custom-file-input" accept="application/pdf">
                                        <label class="custom-file-label border-secondary" for="prescription_file">Choose PDF file (Strictly Max 3MB)</label>
                                    </div>
                                    <small class="form-text text-muted mt-2">
                                        <i class="fas fa-info-circle text-info mr-1"></i> Size and integrity enforcement limit (3MB) is verified via client browser engine and secured via backend <code>finfo_file()</code> binary validation.
                                    </small>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between bg-light border-top">
                                <a href="<?= BASE_URL ?>?page=appointments&action=detail&id=<?= $cleanApptId ?>" class="btn btn-secondary shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Cancel & Return
                                </a>
                                <button type="submit" id="submitBtn" class="btn btn-primary shadow-sm px-4 font-weight-bold">
                                    <i class="fas fa-cloud-upload-alt mr-1"></i> Authorize & Save Prescription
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
    document.addEventListener("DOMContentLoaded", function() {
        const fileInput = document.getElementById('prescription_file');
        const fileValidationError = document.getElementById('fileValidationError');
        const submitBtn = document.getElementById('submitBtn');
        const prescriptionForm = document.getElementById('prescriptionForm');

        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const label = e.target.nextElementSibling;

                if (!file) {
                    if (label) label.textContent = 'Choose PDF file (Strictly Max 3MB)';
                    fileValidationError.classList.add('d-none');
                    fileInput.classList.remove('is-invalid');
                    submitBtn.disabled = false;
                    return;
                }

                if (label) label.textContent = file.name;

                const maxSizeInBytes = 3 * 1024 * 1024;
                const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');

                if (file.size > maxSizeInBytes || !isPdf) {
                    fileValidationError.classList.remove('d-none');
                    fileInput.classList.add('is-invalid');
                    submitBtn.disabled = true;

                    if (!isPdf) {
                        fileValidationError.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Security Rule Failed: Invalid format. Only official <strong>PDF documents</strong> are allowed.';
                    } else {
                        fileValidationError.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Volume Rule Failed: File size is too large (<strong>' + (file.size / (1024 * 1024)).toFixed(2) + ' MB</strong>). Maximum allowed is 3.00 MB.';
                    }
                } else {
                    fileValidationError.classList.add('d-none');
                    fileInput.classList.remove('is-invalid');
                    fileInput.classList.add('is-valid');
                    submitBtn.disabled = false;
                }
            });
        }
    });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>