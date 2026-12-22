<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: ' . (($_SESSION['user']['role'] ?? '') === 'admin' ? '/admin' : '/'));
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $viewPath = dirname(__DIR__) . '/views/auth/login.php';
        require $viewPath;
    }

    public function showRegister(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /');
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $viewPath = dirname(__DIR__) . '/views/auth/register.php';
        require $viewPath;
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe e-mail e senha.'];
            header('Location: /login');
            exit;
        }

        $user = User::verifyCredentials($email, $password);

        if (!$user) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'E-mail ou senha inválidos.'];
            header('Location: /login');
            exit;
        }

        $_SESSION['user'] = $user;
        header('Location: ' . ($user['role'] === 'admin' ? '/admin' : '/'));
        exit;
    }

    public function register(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || $email === '' || strlen($password) < 6) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha nome, e-mail e senha (mín. 6 caracteres).'];
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este e-mail já está cadastrado.'];
            header('Location: /register');
            exit;
        }

        User::create($name, $email, $password, 'client');
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Conta criada! Faça login para continuar.'];
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: /login');
        exit;
    }
}