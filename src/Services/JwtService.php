<?php

namespace Paulo\ApiTeste\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    private string $secret;
    private string $algorithm = 'HS256';

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'];
    }

    public function generate(array $user): string
    {
        $payload = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'iat' => time(),
            'exp' => time() + 3600
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }

    public function validate(string $token): object
    {
        return JWT::decode(
            $token,
            new Key($this->secret, $this->algorithm)
        );
    }
}