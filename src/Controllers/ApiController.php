<?php

namespace Paulo\ApiTeste\Controllers;


use Paulo\ApiTeste\Services\JwtService;
use Paulo\ApiTeste\Services\AuthService;
use Paulo\ApiTeste\Database;
use Paulo\ApiTeste\Http\JsonResponse;

class ApiController
{
    private JwtService $jwtService;
    private AuthService $authService;

    public function __construct()
    {
        $this->jwtService = new JwtService();
        $this->authService = new AuthService();
    }

    public function status(): array
{
    return JsonResponse::success(
        [
            'php_version' => PHP_VERSION
        ],
        'API funcionando'
    );
}

    public function login(): array
{
    $body = $this->getJsonBody();

    return $this->authService->login($body);
}

public function register(): array
{
    $body = $this->getJsonBody();

    return $this->authService->register($body);
}

    public function users(): array
{
    $auth = $this->validateToken();

    if (!$auth['success']) {
        return $auth;
    }

    return JsonResponse::success(
        [
            'authenticated_user' => $auth['data']->email,
            'users' => [
                [
                    'id' => 1,
                    'name' => 'Paulo'
                ],
                [
                    'id' => 2,
                    'name' => 'Maria'
                ]
            ]
        ],
        'Usuários retornados com sucesso'
    );
}

    public function dbTest(): array
    {
        $connection = Database::connect();

        $query = $connection->query("SELECT @@VERSION AS version");

        $result = $query->fetch();

        return [
            'success' => true,
            'database_connected' => true,
            'sql_server_version' => $result['version']
        ];
    }

    private function validateToken(): array
    {
        $headers = getallheaders();

        if (empty($headers['Authorization'])) {
            http_response_code(401);

            return [
                'success' => false,
                'message' => 'Token não informado'
            ];
        }

        $token = str_replace(
            'Bearer ',
            '',
            $headers['Authorization']
        );

        try {
            $decoded = $this->jwtService->validate($token);

            return [
                'success' => true,
                'data' => $decoded
            ];
        } catch (\Exception $e) {
            http_response_code(401);

            return [
                'success' => false,
                'message' => 'Token inválido'
            ];
        }
    }

    private function getJsonBody(): array
    {
        $body = json_decode(
            file_get_contents('php://input'),
            true
        );

        return is_array($body) ? $body : [];
    }

    
}