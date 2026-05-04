<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->userModel = new User($config);
        $this->userModel->ensureDefaultAdmin();
    }

    public function loginForm(): void
    {
        $this->redirectIfAuthenticated();
        $error = $_GET['error'] ?? '';
        $this->render('auth/login', ['error' => $error]);
    }

    public function login(): void
    {
        $this->redirectIfAuthenticated();

        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $user = $this->userModel->findByUsername($username);

        if ($user === null || empty($user['password_hash']) || !password_verify($password, (string) $user['password_hash'])) {
            $this->redirect('/login?error=Invalid username or password');
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => (string) $user['username'],
            'full_name' => (string) ($user['full_name'] ?? $user['username']),
        ];

        session_regenerate_id(true);
        $this->redirect('/');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        $this->redirect('/login');
    }
}
