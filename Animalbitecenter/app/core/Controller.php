<?php

declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function render(string $view, array $data = []): void
    {
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        $appName = $this->config['app']['name'] ?? 'Application';
        $basePath = $this->getBasePath();
        $isLoggedIn = isset($_SESSION['user']);
        $currentUser = $_SESSION['user'] ?? null;
        extract($data);

        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $this->url($path));
        exit;
    }

    protected function url(string $path): string
    {
        $basePath = $this->getBasePath();
        $cleanPath = '/' . ltrim($path, '/');
        return $basePath === '' ? $cleanPath : $basePath . $cleanPath;
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/login');
        }
    }

    protected function redirectIfAuthenticated(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('/');
        }
    }

    private function getBasePath(): string
    {
        $basePath = (string) ($this->config['app']['base_path'] ?? '');
        $basePath = rtrim($basePath, '/');
        return $basePath === '/' ? '' : $basePath;
    }
}
