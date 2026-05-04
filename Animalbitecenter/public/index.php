<?php

declare(strict_types=1);

session_start();

$config = require __DIR__ . '/../config/config.php';

if (($config['app']['base_path'] ?? '') === '') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $detectedBasePath = '';

    if (preg_match('#^(.*?/public)(?:/|$)#', $requestPath, $matches) === 1) {
        $detectedBasePath = $matches[1];
    } else {
        $detectedBasePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    }

    $detectedBasePath = rtrim($detectedBasePath, '/');
    $config['app']['base_path'] = $detectedBasePath === '/' ? '' : $detectedBasePath;
}

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\PatientController;
use App\Controllers\ScheduleController;

$router = new Router();

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/', [HomeController::class, 'index']);

$router->get('/patients', [PatientController::class, 'index']);
$router->get('/patients/create', [PatientController::class, 'create']);
$router->post('/patients/store', [PatientController::class, 'store']);
$router->get('/patients/edit', [PatientController::class, 'edit']);
$router->post('/patients/update', [PatientController::class, 'update']);
$router->post('/patients/delete', [PatientController::class, 'delete']);

$router->get('/schedules', [ScheduleController::class, 'index']);
$router->get('/schedules/create', [ScheduleController::class, 'create']);
$router->post('/schedules/store', [ScheduleController::class, 'store']);
$router->get('/schedules/edit', [ScheduleController::class, 'edit']);
$router->post('/schedules/update', [ScheduleController::class, 'update']);
$router->post('/schedules/delete', [ScheduleController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'], $config);
