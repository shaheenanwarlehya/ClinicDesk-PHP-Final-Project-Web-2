<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';

class ApiController
{
    public function getAppointments(): void
    {
        header('Content-Type: application/json');

        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Missing Authorization header']);
            exit;
        }

        $authHeader = $headers['Authorization'];

        if (!preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid Authorization header format']);
            exit;
        }

        $token = trim($matches[1]);

        $userModel = new UserModel();
        $user = $userModel->findByApiToken($token);

        if (!$user) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid API token']);
            exit;
        }

        $filters = [];
        if (!empty($_GET['status'])) {
            $filters['status'] = trim($_GET['status']);
        }
        if (!empty($_GET['date'])) {
            $filters['date_from'] = trim($_GET['date']);
            $filters['date_to']   = trim($_GET['date']);
        }

        $appointmentModel = new AppointmentModel();
        $appointments = [];
        $page = 1;

        if ($user['role'] === 'admin') {
            $appointments = $appointmentModel->getAll($page, $filters);
        } elseif ($user['role'] === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->findByUserId($user['id']);

            if ($doctor) {
                $appointments = $appointmentModel->getByDoctor($doctor['id'], $page, $filters);
            }
        } elseif ($user['role'] === 'patient') {
            $appointments = $appointmentModel->getByPatient($user['id'], $page, $filters);
        }

        echo json_encode($appointments);
        exit;
    }
}
