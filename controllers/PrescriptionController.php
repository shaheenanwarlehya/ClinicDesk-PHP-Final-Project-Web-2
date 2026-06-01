<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class PrescriptionController
{

    public function add(): void
    {
        Auth::requireRole('doctor');

        $apptId = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? (int)($_POST['appointment_id'] ?? 0)
            : (int)($_GET['appointment_id'] ?? 0);

        if ($apptId <= 0) {
            flash('error', 'Invalid appointment identity constraints.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $apptModel = new AppointmentModel();
        $appt = $apptModel->findById($apptId);

        if (!$appt || $appt['status'] !== 'completed') {
            flash('error', 'Prescriptions can only be issued for completed appointments.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId((int)Auth::currentUser()['id']);

        if (!$doctor) {
            flash('error', 'Critical Error: Your clinical doctor profile is incomplete. Contact administrative support.', 'danger');
            redirect(BASE_URL . '?page=dashboard');
        }

        if ((int)$appt['doctor_id'] !== (int)$doctor['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        $prescModel = new PrescriptionModel();
        if ($prescModel->findByAppointmentId($apptId)) {
            flash('error', 'A medical prescription has already been issued for this appointment lifecycle.', 'warning');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $apptId);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=prescriptions&action=add&appointment_id=' . $apptId);
            }

            $diagnosis = trim($_POST['diagnosis'] ?? '');
            $medications = trim($_POST['medications'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if (empty($diagnosis) || empty($medications)) {
                flash('error', 'Diagnosis and Medications fields are strictly required.', 'danger');
                redirect(BASE_URL . '?page=prescriptions&action=add&appointment_id=' . $apptId);
            }

            $data = [
                'appointment_id' => $apptId,
                'diagnosis'      => $diagnosis,
                'medications'    => $medications,
                'notes'          => !empty($notes) ? $notes : null,
                'file_path'      => null
            ];

            if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['prescription_file'];
                $tmp = $file['tmp_name'];

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($tmp);

                if ($mime !== 'application/pdf') {
                    flash('error', 'Security Restriction: Only authentic PDF documents are allowed.', 'danger');
                    redirect(BASE_URL . '?page=prescriptions&action=add&appointment_id=' . $apptId);
                }

                if ($file['size'] > UPLOAD_MAX_PRESCRIPTION) {
                    flash('error', 'File size constraint failed: Maximum allowed limit is 3MB.', 'danger');
                    redirect(BASE_URL . '?page=prescriptions&action=add&appointment_id=' . $apptId);
                }

                $filename = 'prescription_' . $apptId . '_' . bin2hex(random_bytes(8)) . '.pdf';
                $dest = __DIR__ . '/../public/uploads/prescriptions/' . $filename;

                if (move_uploaded_file($tmp, $dest)) {
                    $data['file_path'] = $filename;
                }
            }

            if ($prescModel->create($data)) {
                flash('success', 'Medical prescription issued successfully.', 'success');
                redirect(BASE_URL . '?page=appointments&action=detail&id=' . $apptId);
            } else {
                flash('error', 'Failed to save the prescription to database records.', 'danger');
                redirect(BASE_URL . '?page=prescriptions&action=add&appointment_id=' . $apptId);
            }
        }

        $pageTitle = "Add Medical Prescription";
        require_once __DIR__ . '/../views/prescriptions/add.php';
    }

    public function myPrescriptions(): void
    {
        Auth::requireRole('patient');
        $userId = (int)Auth::currentUser()['id'];
        $prescriptions = (new PrescriptionModel())->getByPatient($userId);

        $pageTitle = "My Medical Prescriptions";
        require_once __DIR__ . '/../views/prescriptions/my.php';
    }

    public function download(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');

        $prescId = (int)($_GET['id'] ?? 0);
        $prescModel = new PrescriptionModel();
        $presc = $prescModel->findById($prescId);

        if (!$presc || empty($presc['file_path'])) {
            flash('error', 'The requested medical document file is not available.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $user = Auth::currentUser();

        if (Auth::role() === 'patient' && (int)$presc['patient_id'] !== (int)$user['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        if (Auth::role() === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId((int)$user['id']);
            if (!$doctor || (int)$presc['doctor_id'] !== (int)$doctor['id']) {
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $filePath = __DIR__ . '/../public/uploads/prescriptions/' . $presc['file_path'];
        if (!file_exists($filePath)) {
            flash('error', 'Critical Error: Document file path integrity compromised on the server.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="prescription_' . $prescId . '.pdf"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: private, must-revalidate, max-age=0');
        header('Pragma: public');

        if (ob_get_level()) {
            ob_end_clean();
        }

        readfile($filePath);
        exit;
    }
}
