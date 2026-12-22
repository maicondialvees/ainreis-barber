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
        $cpfDigits = preg_replace('/\D+/', '', (string) ($_POST['cpf'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '' || strlen($cpfDigits) !== 11 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha Nome, CPF válido (11 dígitos) e E-mail válido.'];
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'A senha deve ter pelo menos 6 caracteres.'];
            header('Location: /register');
            exit;
        }

        if ($password !== $passwordConfirm) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'A confirmação de senha não confere.'];
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este e-mail já está cadastrado.'];
            header('Location: /register');
            exit;
        }

        if (User::findByCpf($cpfDigits)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este CPF já está cadastrado.'];
            header('Location: /register');
            exit;
        }

        User::create($name, $cpfDigits, $email, $password, 'local', 'client');
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Conta criada com sucesso! Faça login para agendar.'];
        header('Location: /login');
        exit;
    }

    public function socialGoogle(): void
    {
        $clientId = getenv('GOOGLE_CLIENT_ID') ?: '';
        if ($clientId !== '') {
            $redirectUri = urlencode(((!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/auth/google'));
            $url = "https://accounts.google.com/o/oauth2/v2/auth?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code&scope=openid%20email%20profile";
            header('Location: ' . $url);
            exit;
        }

        $_SESSION['social_provider'] = 'google';
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Configure GOOGLE_CLIENT_ID para OAuth real ou use o acesso rápido de cliente abaixo.'];
        header('Location: /login');
        exit;
    }

    public function socialIcloud(): void
    {
        $clientId = getenv('APPLE_CLIENT_ID') ?: '';
        if ($clientId !== '') {
            $redirectUri = urlencode(((!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/auth/icloud'));
            $url = "https://appleid.apple.com/auth/authorize?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code&scope=name%20email";
            header('Location: ' . $url);
            exit;
        }

        $_SESSION['social_provider'] = 'icloud';
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Configure APPLE_CLIENT_ID para Sign in with Apple/iCloud real ou use o acesso rápido abaixo.'];
        header('Location: /login');
        exit;
    }

    public function socialDemoLogin(): void
    {
        $provider = in_array($_POST['provider'] ?? '', ['google', 'icloud'], true) ? $_POST['provider'] : 'google';
        $email = strtolower(trim((string) ($_POST['social_email'] ?? '')));
        $name = trim((string) ($_POST['social_name'] ?? 'Cliente AinReis'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe um e-mail válido para acessar com ' . strtoupper($provider) . '.'];
            header('Location: /login');
            exit;
        }

        $user = User::findOrCreateSocial($provider, $email, $name !== '' ? $name : 'Cliente');
        $_SESSION['user'] = $user;
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Acesso via ' . ($provider === 'icloud' ? 'iCloud' : 'Google') . ' realizado!'];
        header('Location: /');
        exit;
    }

    public function logout(): void
{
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
        $cpfDigits = preg_replace('/\D+/', '', (string) ($_POST['cpf'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '' || strlen($cpfDigits) !== 11 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Preencha Nome, CPF válido (11 dígitos) e E-mail válido.'];
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'A senha deve ter pelo menos 6 caracteres.'];
            header('Location: /register');
            exit;
        }

        if ($password !== $passwordConfirm) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'A confirmação de senha não confere.'];
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este e-mail já está cadastrado.'];
            header('Location: /register');
            exit;
        }

        if (User::findByCpf($cpfDigits)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Este CPF já está cadastrado.'];
            header('Location: /register');
            exit;
        }

        User::create($name, $cpfDigits, $email, $password, 'local', 'client');
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Conta criada com sucesso! Faça login para agendar.'];
        header('Location: /login');
        exit;
    }

    public function socialGoogle(): void
    {
        $clientId = getenv('GOOGLE_CLIENT_ID') ?: '';
        if ($clientId !== '') {
            $redirectUri = urlencode(((!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/auth/google'));
            $url = "https://accounts.google.com/o/oauth2/v2/auth?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code&scope=openid%20email%20profile";
            header('Location: ' . $url);
            exit;
        }

        $_SESSION['social_provider'] = 'google';
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Configure GOOGLE_CLIENT_ID para OAuth real ou use o acesso rápido de cliente abaixo.'];
        header('Location: /login');
        exit;
    }

    public function socialIcloud(): void
    {
        $clientId = getenv('APPLE_CLIENT_ID') ?: '';
        if ($clientId !== '') {
            $redirectUri = urlencode(((!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/auth/icloud'));
            $url = "https://appleid.apple.com/auth/authorize?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code&scope=name%20email";
            header('Location: ' . $url);
            exit;
        }

        $_SESSION['social_provider'] = 'icloud';
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Configure APPLE_CLIENT_ID para Sign in with Apple/iCloud real ou use o acesso rápido abaixo.'];
        header('Location: /login');
        exit;
    }

    public function socialDemoLogin(): void
    {
        $provider = in_array($_POST['provider'] ?? '', ['google', 'icloud'], true) ? $_POST['provider'] : 'google';
        $email = strtolower(trim((string) ($_POST['social_email'] ?? '')));
        $name = trim((string) ($_POST['social_name'] ?? 'Cliente AinReis'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Informe um e-mail válido para acessar com ' . strtoupper($provider) . '.'];
            header('Location: /login');
            exit;
        }

        $user = User::findOrCreateSocial($provider, $email, $name !== '' ? $name : 'Cliente');
        $_SESSION['user'] = $user;
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Acesso via ' . ($provider === 'icloud' ? 'iCloud' : 'Google') . ' realizado!'];
        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: /login');
        exit;
    }
}SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
    header('Location: /login');
    exit;
}
}