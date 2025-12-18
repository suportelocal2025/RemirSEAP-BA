<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../routes/web.php';

// Safe database initialization (only runs once per deployment)
ensureDatabaseReady();

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$match = matchRoute($method, $uri, $routes);

if ($match) {
    $controllerName = $match['handler'][0];
    $action = $match['handler'][1];
    $params = $match['params'];
    
    require_once __DIR__ . '/../app/controllers/' . $controllerName . '.php';
    
    $controller = new $controllerName();
    call_user_func_array([$controller, $action], $params);
} else {
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html><head><title>404 - Página não encontrada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head><body class="bg-light">
    <div class="container text-center py-5">
        <h1 class="display-1 text-muted">404</h1>
        <h2>Página não encontrada</h2>
        <a href="/" class="btn btn-primary mt-3">Voltar ao início</a>
    </div></body></html>';
}
