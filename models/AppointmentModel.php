<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseModel.php';

class AppointmentModel extends BaseModel
{

    public function book(array $data): bool
    {
        try {
            $sql = "INSERT INTO appointments
                    (patient_id, doctor_id, appt_date, appt_time, reason)
                    VALUES (?, ?, ?, ?, ?)";

            return $this->execute($sql, 'iisss', [
                (int)$data['patient_id'],
                (int)$data['doctor_id'],
                trim($data['appt_date']),
                trim($data['appt_time']),
                !empty($data['reason']) ? trim($data['reason']) : null
            ]);
        } catch (mysqli_sql_exception $e) {

            error_log("Database Error in Appointment Booking: " . $e->getMessage());
            return false;
        }
    }

    public function hasConflict(int $doctorId, string $date, string $time): bool
    {
        $sql = "SELECT COUNT(*) as cnt
                FROM appointments
                WHERE doctor_id = ?
                AND appt_date = ?
                AND appt_time = ?
                AND status != 'cancelled'";

        $row = $this->fetchOne($sql, 'iss', [
            $doctorId,
            trim($date),
            trim($time)
        ]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function getByPatient(int $patientId, int $page, array $filters = []): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $conditions = ["a.patient_id = ?"];
        $params = [$patientId];
        $types = 'i';

        if (!empty($filters['status'])) {
            $conditions[] = "a.status = ?";
            $params[] = trim($filters['status']);
            $types .= 's';
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = trim($filters['date_from']);
            $types .= 's';
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = trim($filters['date_to']);
            $types .= 's';
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT
                    a.*,
                    u.name as doctor_name,
                    s.name as specialization_name
                FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users u ON d.user_id = u.id
                JOIN specializations s ON d.specialization_id = s.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;
        $types .= 'ii';

        return $this->fetchAll($sql, $types, $params);
    }

    public function getByDoctor(int $doctorId, int $page, array $filters = []): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $conditions = ["a.doctor_id = ?"];
        $params = [$doctorId];
        $types = 'i';

        if (!empty($filters['status'])) {
            $conditions[] = "a.status = ?";
            $params[] = trim($filters['status']);
            $types .= 's';
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = trim($filters['date_from']);
            $types .= 's';
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = trim($filters['date_to']);
            $types .= 's';
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);

        $sql = "SELECT
                    a.*,
                    u.name as patient_name
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                $where
                ORDER BY a.appt_date ASC, a.appt_time ASC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;
        $types .= 'ii';

        return $this->fetchAll($sql, $types, $params);
    }

    public function getDoctorStats(int $doctorId): array
    {
        $stats = [
            'pending_confirmations' => 0,
            'completed_treatments' => 0,
            'total_month_load' => 0
        ];

        $sqlPending = "SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ? AND status = 'pending'";
        $row = $this->fetchOne($sqlPending, 'i', [$doctorId]);
        $stats['pending_confirmations'] = (int)($row['cnt'] ?? 0);

        $sqlCompleted = "SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ? AND status = 'completed'";
        $row = $this->fetchOne($sqlCompleted, 'i', [$doctorId]);
        $stats['completed_treatments'] = (int)($row['cnt'] ?? 0);

        $sqlMonth = "SELECT COUNT(*) as cnt FROM appointments WHERE doctor_id = ? AND MONTH(appt_date) = MONTH(CURRENT_DATE()) AND YEAR(appt_date) = YEAR(CURRENT_DATE())";
        $row = $this->fetchOne($sqlMonth, 'i', [$doctorId]);
        $stats['total_month_load'] = (int)($row['cnt'] ?? 0);

        return $stats;
    }

    public function getPatientAppointmentNumber(int $patientId, int $appointmentId): int
    {
        $sql = "SELECT COUNT(*) as rank FROM appointments WHERE patient_id = ? AND id <= ?";
        $row = $this->fetchOne($sql, 'ii', [$patientId, $appointmentId]);
        return (int)($row['rank'] ?? 1);
    }

    public function getAll(int $page, array $filters = []): array
    {
        $perPage = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $perPage;

        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($filters['doctor_id'])) {
            $conditions[] = "a.doctor_id = ?";
            $params[] = (int)$filters['doctor_id'];
            $types .= 'i';
        }

        if (!empty($filters['patient_search'])) {
            $conditions[] = "(pu.name LIKE ? OR pu.email LIKE ?)";
            $search = '%' . trim($filters['patient_search']) . '%';
            $params[] = $search;
            $params[] = $search;
            $types .= 'ss';
        }

        if (!empty($filters['status'])) {
            $conditions[] = "a.status = ?";
            $params[] = trim($filters['status']);
            $types .= 's';
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = trim($filters['date_from']);
            $types .= 's';
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = trim($filters['date_to']);
            $types .= 's';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT
                    a.*,
                    pu.name as patient_name,
                    du.name as doctor_name,
                    s.name as specialization_name
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                JOIN specializations s ON d.specialization_id = s.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ? OFFSET ?";

        $params[] = $perPage;
        $params[] = $offset;
        $types .= 'ii';

        return $this->fetchAll($sql, $types, $params);
    }

    public function countFiltered(string $scope = 'all', int $scopeId = 0, array $filters = []): int
    {
        $conditions = [];
        $params = [];
        $types = '';

        if ($scope === 'patient') {
            $conditions[] = "a.patient_id = ?";
            $params[] = $scopeId;
            $types .= 'i';
        } elseif ($scope === 'doctor') {
            $conditions[] = "a.doctor_id = ?";
            $params[] = $scopeId;
            $types .= 'i';
        }

        if (!empty($filters['patient_search'])) {
            $conditions[] = "(pu.name LIKE ? OR pu.email LIKE ?)";
            $search = '%' . trim($filters['patient_search']) . '%';
            $params[] = $search;
            $params[] = $search;
            $types .= 'ss';
        }

        if (!empty($filters['status'])) {
            $conditions[] = "a.status = ?";
            $params[] = trim($filters['status']);
            $types .= 's';
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = trim($filters['date_from']);
            $types .= 's';
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = trim($filters['date_to']);
            $types .= 's';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT COUNT(*) as cnt
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                $where";

        $row = $this->fetchOne($sql, $types, $params);
        return (int)($row['cnt'] ?? 0);
    }

    public function updateStatus(int $id, string $status, string $notes = ""): bool
    {
        $allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses, true)) {
            return false;
        }

        $sql = "UPDATE appointments
                SET status = ?,
                    doctor_notes = ?
                WHERE id = ?";

        return $this->execute($sql, 'ssi', [trim($status), trim($notes), $id]);
    }

    public function updateStatusWithLog(int $id, string $newStatus, int $changedByUserId, string $reasonOrNotes = ""): bool
    {
        $allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (!in_array($newStatus, $allowedStatuses, true)) {
            return false;
        }

        $currentAppt = $this->findById($id);
        if (!$currentAppt) {
            return false;
        }

        $oldStatus = $currentAppt['status'];

        try {

            $this->db->getConnection()->begin_transaction();

            if ($newStatus === 'cancelled') {

                if (mb_strlen(trim($reasonOrNotes)) < 10) {
                    $this->db->getConnection()->rollback();
                    return false;
                }

                $sql = "UPDATE appointments
                        SET status = ?,
                            cancelled_by = ?,
                            cancellation_reason = ?
                        WHERE id = ?";

                $updated = $this->execute($sql, 'sisi', [
                    $newStatus,
                    $changedByUserId,
                    trim($reasonOrNotes),
                    $id
                ]);
            } else {
                $sql = "UPDATE appointments
                        SET status = ?,
                            doctor_notes = CASE
                                WHEN ? = 1 THEN ?
                                ELSE doctor_notes
                            END
                        WHERE id = ?";

                $updated = $this->execute($sql, 'sisi', [
                    $newStatus,
                    !empty($reasonOrNotes) ? 1 : 0,
                    trim($reasonOrNotes),
                    $id
                ]);
            }

            if (!$updated) {
                $this->db->getConnection()->rollback();
                return false;
            }

            $logSql = "INSERT INTO appointment_logs
                       (appointment_id, changed_by_user_id, old_status, new_status, note)
                       VALUES (?, ?, ?, ?, ?)";

            $logged = $this->execute($logSql, 'iisss', [
                $id,
                $changedByUserId,
                $oldStatus,
                $newStatus,
                trim($reasonOrNotes)
            ]);

            if (!$logged) {
                $this->db->getConnection()->rollback();
                return false;
            }

            $this->db->getConnection()->commit();
            return true;
        } catch (Throwable $e) {

            $this->db->getConnection()->rollback();
            error_log("Critical Error in updateStatusWithLog Transaction: " . $e->getMessage());
            return false;
        }
    }

    public function cancelAppointment(int $apptId, int $userId, string $reason): bool
    {
        try {
            $this->db->getConnection()->begin_transaction();

            $row = $this->fetchOne("SELECT status FROM appointments WHERE id = ?", 'i', [$apptId]);
            $oldStatus = $row ? $row['status'] : 'pending';

            $updateSql = "UPDATE appointments
                          SET status = 'cancelled', cancelled_by = ?, cancellation_reason = ?
                          WHERE id = ?";
            $this->execute($updateSql, 'isi', [$userId, trim($reason), $apptId]);

            $logSql = "INSERT INTO appointment_logs (appointment_id, changed_by_user_id, old_status, new_status, note)
                       VALUES (?, ?, ?, 'cancelled', ?)";
            $this->execute($logSql, 'iiss', [$apptId, $userId, $oldStatus, trim($reason)]);

            $this->db->getConnection()->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->getConnection()->rollback();
            error_log("Audit Log Transaction Failed: " . $e->getMessage());
            return false;
        }
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT
                    a.*,
                    pu.name as patient_name,
                    du.name as doctor_name,
                    s.name as specialization_name
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                JOIN specializations s ON d.specialization_id = s.id
                WHERE a.id = ?";

        return $this->fetchOne($sql, 'i', [$id]);
    }

    public function getTodayCount(): int
    {
        $sql = "SELECT COUNT(*) as cnt FROM appointments WHERE appt_date = CURRENT_DATE";
        $row = $this->fetchOne($sql);
        return (int)($row['cnt'] ?? 0);
    }

    public function getWeeklyStatsByStatus(): array
    {
        $sql = "SELECT status, COUNT(*) as total
                FROM appointments
                WHERE YEARWEEK(appt_date, 1) = YEARWEEK(CURRENT_DATE, 1)
                GROUP BY status";
        return $this->fetchAll($sql);
    }

    public function getRecentAppointments(int $limit = 5): array
    {
        $sql = "SELECT
                    a.*,
                    pu.name as patient_name,
                    du.name as doctor_name,
                    s.name as specialization_name
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                JOIN specializations s ON d.specialization_id = s.id
                ORDER BY a.appt_date DESC, a.appt_time DESC
                LIMIT ?";
        return $this->fetchAll($sql, 'i', [$limit]);
    }

    public function getChartDataLast14Days(): array
    {
        $sql = "SELECT
                    appt_date,
                    COUNT(*) as total
                FROM appointments
                WHERE appt_date >= DATE_SUB(CURRENT_DATE, INTERVAL 14 DAY)
                GROUP BY appt_date
                ORDER BY appt_date ASC";
        return $this->fetchAll($sql);
    }

    public function getReportData(array $filters = []): array
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($filters['doctor_id'])) {
            $conditions[] = "a.doctor_id = ?";
            $params[] = (int)$filters['doctor_id'];
            $types .= 'i';
        }

        if (!empty($filters['status'])) {
            $conditions[] = "a.status = ?";
            $params[] = trim($filters['status']);
            $types .= 's';
        }

        if (!empty($filters['date_from'])) {
            $conditions[] = "a.appt_date >= ?";
            $params[] = trim($filters['date_from']);
            $types .= 's';
        }

        if (!empty($filters['date_to'])) {
            $conditions[] = "a.appt_date <= ?";
            $params[] = trim($filters['date_to']);
            $types .= 's';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        $sql = "SELECT
                    a.*,
                    pu.name as patient_name,
                    du.name as doctor_name,
                    s.name as specialization_name
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                JOIN doctors d ON a.doctor_id = d.id
                JOIN users du ON d.user_id = du.id
                JOIN specializations s ON d.specialization_id = s.id
                $where
                ORDER BY a.appt_date DESC, a.appt_time DESC";

        return $this->fetchAll($sql, $types, $params);
    }

    public function getLogs(int $apptId): array
    {
        $sql = "SELECT l.*, u.name as changed_by_name, u.role as changed_by_role
                FROM appointment_logs l
                JOIN users u ON l.changed_by_user_id = u.id
                WHERE l.appointment_id = ?
                ORDER BY l.changed_at DESC";
        return $this->fetchAll($sql, 'i', [$apptId]);
    }

    public function getWeeklyCalendar(int $doctorId, int $weekOffset): array
    {
        $sql = "SELECT a.*, pu.name as patient_name
                FROM appointments a
                JOIN users pu ON a.patient_id = pu.id
                WHERE a.doctor_id = ? 
                AND YEARWEEK(a.appt_date, 1) = YEARWEEK(DATE_ADD(CURRENT_DATE, INTERVAL ? WEEK), 1)
                ORDER BY a.appt_date ASC, a.appt_time ASC";
        return $this->fetchAll($sql, 'ii', [$doctorId, $weekOffset]);
    }
}
