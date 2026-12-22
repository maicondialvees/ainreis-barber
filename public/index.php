<?php

declare(strict_types=1);

session_start();

$rootPath = dirname(__DIR__);
$composerAutoload = $rootPath . '/vendor/autoload.php';

if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class) use ($rootPath): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $rootPath . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    });
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim($uriPath, '/');
if ($path !== '/') {
    $path = rtrim($path, '/');
}

\App\Config\Database::getConnection();

$routes = [
    'GET /' => [\App\Controllers\HomeController::class, 'index'],
    'POST /agendar' => [\App\Controllers\HomeController::class, 'storeAppointment'],
    'GET /login' => [\App\Controllers\AuthController::class, 'showLogin'],
    'POST /login' => [\App\Controllers\AuthController::class, 'login'],
    'GET /register' => [\App\Controllers\AuthController::class, 'showRegister'],
    'POST /register' => [\App\Controllers\AuthController::class, 'register'],
    'GET /auth/google' => [\App\Controllers\AuthController::class, 'socialGoogle'],
    'GET /auth/icloud' => [\App\Controllers\AuthController::class, 'socialIcloud'],
    'POST /auth/social-demo' => [\App\Controllers\AuthController::class, 'socialDemoLogin'],
    'GET /logout' => [\App\Controllers\AuthController::class, 'logout'],
    'GET /admin' => [\App\Controllers\AdminController::class, 'dashboard'],
    'GET /admin/dre.csv' => [\App\Controllers\AdminController::class, 'exportDreCsv'],
    'POST /admin/agendamentos/status' => [\App\Controllers\AdminController::class, 'updateStatus'],
    'POST /admin/servicos' => [\App\Controllers\AdminController::class, 'storeService'],
    'POST /admin/barbeiros' => [\App\Controllers\AdminController::class, 'storeBarber'],
    'POST /admin/produtos' => [\App\Controllers\AdminController::class, 'storeProduct'],
    'POST /admin/caixa/venda' => [\App\Controllers\AdminController::class, 'storeCashSale'],
    'POST /admin/caixa/despesa' => [\App\Controllers\AdminController::class, 'storeCashExpense'],
    'POST /admin/notificacoes/ler' => [\App\Controllers\AdminController::class, 'markNotificationsRead'],
];

$routeKey = $method . ' ' . $path;

if (!isset($routes[$routeKey])) {
    http_response_code(404);
    echo '<h1>404 - Rota nao encontrada</h1><p><a href="/">Voltar ao inicio</a></p>';
    exit;
}

[$controllerClass, $action] = $routes[$routeKey];

if (!class_exists($controllerClass)) {
    http_response_code(500);
    echo '<h1>Controller ainda nao criado</h1><p>' . htmlspecialchars($controllerClass, ENT_QUOTES, 'UTF-8') . '</p>';
    exit;
}

$controller = new $controllerClass();
$controller->$action();