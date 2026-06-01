<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/PrescriptionModel.php';

class DashboardController
{

    public function index(): void
    {
        Auth::requireRole('admin', 'doctor', 'patient');
        $role = Auth::role();

        switch ($role) {
            case 'admin':
                $this->adminDashboard();
                break;
            case 'doctor':
                $this->doctorDashboard();
                break;
            case 'patient':
                $this->patientDashboard();
                break;
            default:
                redirect(BASE_URL . '?page=login');
        }
    }

    private function adminDashboard(): void
    {
        $userModel = new UserModel();
        $apptModel = new AppointmentModel();

        $roleStats = $userModel->getRoleStats();
        $todayAppt = $apptModel->getTodayCount();
        $weekStats = $apptModel->getWeeklyStatsByStatus();
        $recentAppt = $apptModel->getRecentAppointments(5);

        $chartDataRaw = $apptModel->getChartDataLast14Days();
        $chartJson = json_encode($chartDataRaw);

        $pendingRequestsCount = $userModel->getPendingRequestsCount();

        $pageTitle = "Admin Dashboard";
        require_once __DIR__ . '/../views/dashboard/admin.php';
    }

    private function doctorDashboard(): void
    {
        $user = Auth::currentUser();
        $doctorModel = new DoctorModel();
        $doctor = $doctorModel->findByUserId((int)$user['id']);

        if (!$doctor) {
            flash('error', 'Doctor profile record missing. Access denied.', 'danger');
            redirect(BASE_URL . '?page=login');
        }

        $doctorId = (int)$doctor['id'];
        $apptModel = new AppointmentModel();

        $todayAppts = $apptModel->getByDoctor($doctorId, 1, [
            'date_from' => date('Y-m-d'),
            'date_to'   => date('Y-m-d')
        ]);

        $totalMonth = $apptModel->countFiltered('doctor', $doctorId, [
            'date_from' => date('Y-m-01'),
            'date_to'   => date('Y-m-t')
        ]);

        $pending   = $apptModel->countFiltered('doctor', $doctorId, ['status' => 'pending']);
        $completed = $apptModel->countFiltered('doctor', $doctorId, ['status' => 'completed']);

        $pageTitle = "Doctor Dashboard";
        require_once __DIR__ . '/../views/dashboard/doctor.php';
    }

    private function patientDashboard(): void
    {
        $user = Auth::currentUser();
        $userId = (int)$user['id'];
        $apptModel = new AppointmentModel();

        $pendingAppts   = $apptModel->getByPatient($userId, 1, ['status' => 'pending']);
        $confirmedAppts = $apptModel->getByPatient($userId, 1, ['status' => 'confirmed']);
        $activeAppts    = array_merge($pendingAppts, $confirmedAppts);

        $totalCompleted = $apptModel->countFiltered('patient', $userId, ['status' => 'completed']);

        $prescriptionModel = new PrescriptionModel();
        $totalPrescriptions = $prescriptionModel->countByPatient($userId);

        $pageTitle = "Patient Dashboard";
        require_once __DIR__ . '/../views/dashboard/patient.php';
    }
}
