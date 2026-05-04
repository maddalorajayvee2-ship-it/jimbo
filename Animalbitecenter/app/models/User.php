<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    private function ensureTable(): void
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(100) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(150) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )'
        );
        $this->ensureSchemaUpgrades();
    }

    private function ensureSchemaUpgrades(): void
    {
        $columns = $this->db->query('SHOW COLUMNS FROM users')->fetchAll();
        $names = array_column($columns, 'Field');

        if (in_array('google_sub', $names, true)) {
            $this->db->exec('ALTER TABLE users DROP COLUMN google_sub');
        }

        $passwordNullable = 'YES';
        foreach ($columns as $col) {
            if (($col['Field'] ?? '') === 'password_hash') {
                $passwordNullable = strtoupper((string) ($col['Null'] ?? 'YES'));
                break;
            }
        }

        if ($passwordNullable === 'YES') {
            $placeholder = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
            $assign = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE password_hash IS NULL');
            $assign->execute(['hash' => $placeholder]);
            $this->db->exec('ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL');
        }
    }

    public function findByUsername(string $username): ?array
    {
        $this->ensureTable();
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function ensureDefaultAdmin(): void
    {
        $this->ensureTable();
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM users');
        $row = $stmt->fetch();
        $total = (int) ($row['total'] ?? 0);

        if ($total > 0) {
            return;
        }

        $insert = $this->db->prepare(
            'INSERT INTO users (username, password_hash, full_name) VALUES (:username, :password_hash, :full_name)'
        );
        $insert->execute([
            'username' => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name' => 'System Administrator',
        ]);
    }
}
