<?php

namespace Paulo\ApiTeste\Controller;

use Firebase\JWT\JWT;
use Firebase\JWT\Key; 

class ApiController
{
    public function status(): array
    {
        return [
            'success' => true,
            'message' => 'API funcionando',
            'php_version' => PHP_VERSION
        ];
    }

    public function users(): array
{
    $auth = $this->validateToken();

    if (!$auth['success']) {
        return $auth;
    }

    return [
        'success' => true,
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
    ];
}
    public function login(): array
{
    $body = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (
        empty($body['email']) ||
        empty($body['password'])
    ) {
        http_response_code(400);

        return [
            'success' => false,
            'message' => 'Email e senha são obrigatórios'
        ];
    }

    $payload = [
        'email' => $body['email'],
        'iat' => time(),
        'exp' => time() + 3600
    ];

    $token = JWT::encode(
    $payload,
    'minha_chave_super_secreta_123456789_token_api',
    'HS256'
);

    return [
        'success' => true,
        'message' => 'Login realizado com sucesso',
        'token' => $token
    ];
}

public function validateToken(): array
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
        $decoded = JWT::decode(
            $token,
            new Key(
                'minha_chave_super_secreta_123456789_token_api',
                'HS256'
            )
        );

        return [
            'success' => true,
            'data' => $decoded
        ];
    } catch (\Exception $e) {
        http_response_code(401);

        return [
            'success' => false,
            'message' => 'Token inválido',
            'error' => $e->getMessage()
        ];
    }
}

}