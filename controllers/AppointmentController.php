<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/paginator.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

class AppointmentController
{
    public function index(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        $role = Auth::role();
        $userId = (int)Auth::currentUser()['id'];
        $apptModel = new AppointmentModel();
        $page = max(1, (int)($_GET['p'] ?? 1));

        $filters = [
            'status'    => trim($_GET['status'] ?? ''),
            'date_from' => trim($_GET['date_from'] ?? ''),
            'date_to'   => trim($_GET['date_to'] ?? '')
        ];

        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            if (strtotime($filters['date_from']) > strtotime($filters['date_to'])) {
                flash('error', 'Constraint Error: The start date ("From") cannot be after the end date ("To"). Please select a valid date range.', 'danger');
                $redirectParams = ['page=appointments'];
                if (!empty($_GET['view'])) $redirectParams[] = 'view=' . urlencode($_GET['view']);
                if (!empty($_GET['status'])) $redirectParams[] = 'status=' . urlencode($_GET['status']);
                if (!empty($_GET['doctor_id'])) $redirectParams[] = 'doctor_id=' . urlencode($_GET['doctor_id']);
                if (!empty($_GET['patient_search'])) $redirectParams[] = 'patient_search=' . urlencode($_GET['patient_search']);
                redirect(BASE_URL . '?' . implode('&', $redirectParams));
            }
        }

        if ($role === 'admin') {
            $filters['doctor_id'] = trim($_GET['doctor_id'] ?? '');
            $filters['patient_search'] = trim($_GET['patient_search'] ?? '');
            $appointments = $apptModel->getAll($page, $filters);
            $total = $apptModel->countFiltered('all', 0, $filters);
            $doctors = (new DoctorModel())->getAll();
        } elseif ($role === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId($userId);

            if (!$doctor) {
                flash('error', 'Critical Error: Doctor profile is missing. Please contact the system administrator.', 'danger');
                redirect(BASE_URL . '?page=dashboard');
            }

            $doctorStats = $apptModel->getDoctorStats((int)$doctor['id']);

            $viewMode = $_GET['view'] ?? 'calendar';
            if ($viewMode === 'list') {
                $filters['doctor_id'] = (int)$doctor['id'];
                $appointments = $apptModel->getAll($page, $filters);
                $total = $apptModel->countFiltered('all', 0, $filters);
                $useCalendarView = false;
            } else {
                $weekOffset = (int)($_GET['week'] ?? 0);
                $appointments = $apptModel->getWeeklyCalendar((int)$doctor['id'], $weekOffset);
                $total = 0;
                $useCalendarView = true;
            }
        } else {
            $appointments = $apptModel->getByPatient($userId, $page, $filters);
            $total = $apptModel->countFiltered('patient', $userId, $filters);
            $useCalendarView = false;
        }

        $paginator = new Paginator($total, ITEMS_PER_PAGE, $page);
        $pageTitle = "Appointments Management";
        require_once __DIR__ . '/../views/appointments/index.php';
    }

    public function book(): void
    {
        Auth::requireRole('patient');
        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
                flash('error', 'Security token validation failed.', 'danger');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            if (empty($_POST['doctor_id']) || empty($_POST['appt_date']) || empty($_POST['appt_time'])) {
                flash('error', 'All fields (Doctor, Date, Time) are strictly required.', 'danger');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $doctorId = (int)$_POST['doctor_id'];
            $date = trim($_POST['appt_date']);
            $time = trim($_POST['appt_time']);
            $reason = trim($_POST['reason'] ?? '');

            if (strtotime($date) < strtotime(date('Y-m-d'))) {
                flash('error', 'Invalid date Selection. Cannot book appointments in the past.', 'danger');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $available = $doctorModel->getAvailableDays($doctorId);
            $dayOfWeek = date('D', strtotime($date));
            if (!in_array($dayOfWeek, $available, true)) {
                flash('error', 'The selected doctor is not available on ' . $dayOfWeek, 'danger');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $apptModel = new AppointmentModel();
            if ($apptModel->hasConflict($doctorId, $date, $time)) {
                flash('error', 'This time slot is already booked. Please choose another time.', 'warning');
                redirect(BASE_URL . '?page=appointments&action=book');
            }

            $apptModel->book([
                'patient_id' => (int)Auth::currentUser()['id'],
                'doctor_id'  => $doctorId,
                'appt_date'  => $date,
                'appt_time'  => $time,
                'reason'     => $reason
            ]);

            flash('success', 'Your appointment has been booked successfully and is pending confirmation.', 'success');
            redirect(BASE_URL . '?page=appointments');
        }

        $pageTitle = "Book a New Appointment";
        require_once __DIR__ . '/../views/appointments/book.php';
    }

    public function detail(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        $id = (int)($_GET['id'] ?? 0);
        $appt = (new AppointmentModel())->findById($id);

        if (!$appt) {
            require_once __DIR__ . '/../views/errors/404.php';
            exit;
        }

        $user = Auth::currentUser();

        if (Auth::role() === 'patient' && (int)$appt['patient_id'] !== (int)$user['id']) {
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }

        if (Auth::role() === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId((int)$user['id']);
            if (!$doctor || (int)$appt['doctor_id'] !== (int)$doctor['id']) {
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $logs = [];
        if (Auth::role() === 'admin') {
            $logs = (new AppointmentModel())->getLogs($id);
        }

        $apptNumber = (new AppointmentModel())->getPatientAppointmentNumber((int)$appt['patient_id'], $id);

        $pageTitle = "Appointment Specification Detail";
        require_once __DIR__ . '/../views/appointments/detail.php';
    }

    public function updateStatus(): void
    {
        Auth::requireRole('admin', 'doctor');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=appointments');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        if (empty($_POST['id']) || empty($_POST['status'])) {
            flash('error', 'Invalid parameter constraints.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $id = (int)$_POST['id'];
        $status = trim($_POST['status']);
        $notes = trim($_POST['notes'] ?? '');
        $cancellationReason = trim($_POST['cancellation_reason'] ?? '');

        $apptModel = new AppointmentModel();
        $appt = $apptModel->findById($id);
        if (!$appt) {
            flash('error', 'Requested appointment records not found.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        if (Auth::role() === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId((int)Auth::currentUser()['id']);
            if (!$doctor || (int)$appt['doctor_id'] !== (int)$doctor['id']) {
                require_once __DIR__ . '/../views/errors/403.php';
                exit;
            }
        }

        $allowedTransitions = [
            'pending'    => ['confirmed', 'cancelled'],
            'confirmed'  => ['completed', 'cancelled'],
            'completed'  => [],
            'cancelled'  => []
        ];

        if (!in_array($status, $allowedTransitions[$appt['status']] ?? [], true)) {
            flash('error', 'Critical Error: Unauthorized or invalid appointment status transition.', 'danger');
            redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
        }

        if ($status === 'cancelled') {
            if (mb_strlen($cancellationReason) < 10) {
                flash('error', 'Cancellation constraint failed: Reason is required and must be at least 10 characters.', 'danger');
                redirect(BASE_URL . '?page=appointments&action=detail&id=' . $id);
            }
            $notes = $cancellationReason;
        }

        $changedByUserId = (int)Auth::currentUser()['id'];
        $apptModel->updateStatusWithLog($id, $status, $changedByUserId, $notes);

        flash('success', 'Appointment status transitioned and audited successfully.', 'success');
        redirect(BASE_URL . '?page=appointments');
    }

    public function cancel(): void
    {
        Auth::requireRole('patient');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '?page=appointments');
        }
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            flash('error', 'Security token validation failed.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        if (empty($_POST['id'])) {
            flash('error', 'Missing identity key context.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $id = (int)$_POST['id'];
        $cancellationReason = trim($_POST['cancellation_reason'] ?? '');

        if (mb_strlen($cancellationReason) < 10) {
            flash('error', 'Cancellation constraint failed: Reason is required and must be at least 10 characters.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $apptModel = new AppointmentModel();
        $appt = $apptModel->findById($id);

        if (!$appt || (int)$appt['patient_id'] !== (int)Auth::currentUser()['id'] || $appt['status'] !== 'pending') {
            flash('error', 'Unauthorized access: You cannot cancel this appointment lifecycle.', 'danger');
            redirect(BASE_URL . '?page=appointments');
        }

        $changedByUserId = (int)Auth::currentUser()['id'];
        $apptModel->updateStatusWithLog($id, 'cancelled', $changedByUserId, $cancellationReason);

        flash('success', 'Your appointment has been cancelled and audited successfully.', 'success');
        redirect(BASE_URL . '?page=appointments');
    }
}
