<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class PrescriptionModel extends BaseModel
{

    public function findByAppointmentId(int $apptId): ?array
    {
        $sql = "SELECT * FROM prescriptions WHERE appointment_id = ? LIMIT 1";
        return $this->fetchOne($sql, 'i', [$apptId]);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO prescriptions (appointment_id, diagnosis, medications, notes, file_path) VALUES (?, ?, ?, ?, ?)";

        $this->execute($sql, 'issss', [
            (int)$data['appointment_id'],
            trim($data['diagnosis']),
            trim($data['medications']),
            !empty($data['notes']) ? trim($data['notes']) : null,
            !empty($data['file_path']) ? trim($data['file_path']) : null
        ]);

        return $this->lastInsertId();
    }

    public function getByPatient(int $patientId): array
    {
        $sql = "SELECT p.*, a.appt_date, du.name as doctor_name
                FROM prescriptions p
                JOIN appointments a ON p.appointment_id = a.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                WHERE a.patient_id = ?
                ORDER BY a.appt_date DESC";

        return $this->fetchAll($sql, 'i', [$patientId]);
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, a.patient_id, a.doctor_id
                FROM prescriptions p
                JOIN appointments a ON p.appointment_id = a.id
                WHERE p.id = ? LIMIT 1";

        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function countByPatient(int $patientId): int
    {
        $sql = "SELECT COUNT(*) as cnt
                FROM prescriptions p
                JOIN appointments a ON p.appointment_id = a.id
                WHERE a.patient_id = ?";

        $row = $this->fetchOne($sql, 'i', [$patientId]);
        return (int)($row['cnt'] ?? 0);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE prescriptions SET diagnosis = ?, medications = ?, notes = ?, file_path = ? WHERE id = ?";
        return (bool)$this->execute($sql, 'ssssi', [
            trim($data['diagnosis'] ?? ''),
            trim($data['medications'] ?? ''),
            !empty($data['notes']) ? trim($data['notes']) : null,
            !empty($data['file_path']) ? trim($data['file_path']) : null,
            $id
        ]);
    }
}
