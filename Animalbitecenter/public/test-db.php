<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/Database.php';

$config = require __DIR__ . '/../config/config.php';

$pdo = \App\Core\Database::connect($config);
$stmt = $pdo->query('SELECT DATABASE() AS db_name, NOW() AS current_time');
$row = $stmt->fetch();

echo 'Database connected!<br>';
echo 'Database: ' . htmlspecialchars((string) ($row['db_name'] ?? 'unknown')) . '<br>';
echo 'Time: ' . htmlspecialchars((string) ($row['current_time'] ?? 'unknown'));
