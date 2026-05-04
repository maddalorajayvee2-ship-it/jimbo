<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Bulletin extends Model
{
    private function ensureTable(): void
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS bulletins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(180) NOT NULL,
                announcement TEXT NOT NULL,
                image_url VARCHAR(500) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )'
        );
    }

    public function all(): array
    {
        $this->ensureTable();
        $stmt = $this->db->query('SELECT * FROM bulletins ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $this->ensureTable();
        $stmt = $this->db->prepare(
            'INSERT INTO bulletins (title, announcement, image_url)
             VALUES (:title, :announcement, :image_url)'
        );
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $this->ensureTable();
        $stmt = $this->db->prepare('DELETE FROM bulletins WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
