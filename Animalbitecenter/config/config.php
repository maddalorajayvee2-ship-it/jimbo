<?php

declare(strict_types=1);

$config = [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'animal_bite_center',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'Animal Bite Center System',
        'base_path' => '',
    ],
];

$localOverride = __DIR__ . '/local.php';
if (is_file($localOverride)) {
    /** @var array<string, mixed> $local */
    $local = require $localOverride;
    if (is_array($local)) {
        $config = array_replace_recursive($config, $local);
    }
}

return $config;
