<?php

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);

$dotenv->safeLoad();

use Paulo\ApiTeste\Controllers\ApiController;

header('Content-Type: application/json');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = new ApiController();

switch ($uri) {
    case '/':
    case '/status':
        $response = $controller->status();
        break;

    case '/users':
        $response = $controller->users();
        break;

    case '/login':
        $response = $controller->login();
        break;

    case '/db-test':
        $response = $controller->dbTest();
        break;

    case '/register':
        $response = $controller->register();
        break;

    default:
        http_response_code(404);

        $response = [
            'success' => false,
            'message' => 'Rota não encontrada'
        ];
        break;
}

echo json_encode(
    $response,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);