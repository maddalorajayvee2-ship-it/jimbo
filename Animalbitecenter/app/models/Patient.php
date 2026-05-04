<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Patient extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM patients ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $patient = $stmt->fetch();
        return $patient ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO patients (full_name, age, sex, contact_number, address, bite_details, medical_notes, document_path)
             VALUES (:full_name, :age, :sex, :contact_number, :address, :bite_details, :medical_notes, :document_path)'
        );

        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE patients
             SET full_name = :full_name,
                 age = :age,
                 sex = :sex,
                 contact_number = :contact_number,
                 address = :address,
                 bite_details = :bite_details,
                 medical_notes = :medical_notes,
                 document_path = :document_path
             WHERE id = :id'
        );

        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM patients WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
