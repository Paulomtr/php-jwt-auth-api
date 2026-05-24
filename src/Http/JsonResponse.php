<?php

namespace Paulo\ApiTeste\Http;

class JsonResponse
{
    public static function success(
        array $data = [],
        string $message = 'Operação realizada com sucesso',
        int $statusCode = 200
    ): array {
        http_response_code($statusCode);

        return array_merge([
            'success' => true,
            'message' => $message
        ], $data);
    }

    public static function error(
        string $message,
        int $statusCode = 400,
        array $data = []
    ): array {
        http_response_code($statusCode);

        return array_merge([
            'success' => false,
            'message' => $message
        ], $data);
    }
}