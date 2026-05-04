<?php
declare(strict_types=1);

// This project uses `config/config.php` + `app/core/Database.php`.
// Keep this file as a small compatibility include that returns config.
return require __DIR__ . '/config.php';