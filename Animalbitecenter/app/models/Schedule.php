<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Schedule extends Model
{
    public function allWithPatients(): array
    {
        $stmt = $this->db->query(
            'SELECT s.*, p.full_name
             FROM schedules s
             INNER JOIN patients p ON p.id = s.patient_id
             ORDER BY s.schedule_date ASC, s.schedule_time ASC'
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM schedules WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $schedule = $stmt->fetch();
        return $schedule ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO schedules (patient_id, schedule_date, schedule_time, purpose, status)
             VALUES (:patient_id, :schedule_date, :schedule_time, :purpose, :status)'
        );
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE schedules
             SET patient_id = :patient_id,
                 schedule_date = :schedule_date,
                 schedule_time = :schedule_time,
                 purpose = :purpose,
                 status = :status
             WHERE id = :id'
        );
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM schedules WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
