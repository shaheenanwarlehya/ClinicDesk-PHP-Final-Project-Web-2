<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class ReportController
{

    public function index(): void
    {
        Auth::requireRole('admin');

        $doctorModel = new DoctorModel();
        $doctors = $doctorModel->getAll();

        $filters = $this->extractAndSanitizeFilters();

        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            if ($filters['date_from'] > $filters['date_to']) {
                flash('error', 'Constraint Error: The start date ("From") cannot be after the end date ("To"). Please select a valid date range.', 'danger');
                $redirectParams = ['page=reports'];
                if (!empty($_GET['doctor_id'])) $redirectParams[] = 'doctor_id=' . urlencode($_GET['doctor_id']);
                if (!empty($_GET['status'])) $redirectParams[] = 'status=' . urlencode($_GET['status']);
                redirect(BASE_URL . '?' . implode('&', $redirectParams));
            }
        }

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportCSV($filters);
            return;
        }

        $apptModel = new AppointmentModel();
        $appointments = $apptModel->getReportData($filters);

        $pageTitle = "Relational System Reports";
        require_once __DIR__ . '/../views/reports/index.php';
    }

    private function exportCSV(array $filters): void
    {
        Auth::requireRole('admin');

        $apptModel = new AppointmentModel();
        $appointments = $apptModel->getReportData($filters);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="appointments_report_' . date('Ymd_His') . '.csv"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $output = fopen('php://output', 'w');
        if ($output === false) {
            error_log("Critical Error: Failed to generate system export stream.");
            flash('error', 'Failed to generate CSV export.', 'danger');
            redirect(BASE_URL . '?page=reports');
        }

        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, ['Patient Name', 'Doctor Name', 'Specialization', 'Date', 'Time', 'Status', 'Booking Reason']);

        foreach ($appointments as $row) {
            fputcsv($output, [
                $row['patient_name'] ?? 'N/A',
                $row['doctor_name'] ?? 'N/A',
                $row['specialization_name'] ?? 'N/A',
                $row['appt_date'] ?? 'N/A',
                $row['appt_time'] ?? 'N/A',
                ucfirst($row['status'] ?? 'N/A'),
                $row['reason'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }

    private function extractAndSanitizeFilters(): array
    {
        return [
            'date_from' => !empty($_GET['date_from']) ? trim($_GET['date_from']) : date('Y-m-01'),
            'date_to'   => !empty($_GET['date_to']) ? trim($_GET['date_to']) : date('Y-m-d'),
            'doctor_id' => !empty($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : '',
            'status'    => !empty($_GET['status']) ? trim($_GET['status']) : ''
        ];
    }
}
