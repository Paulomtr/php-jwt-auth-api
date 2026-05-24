<?php

namespace Paulo\ApiTeste;

use PDO;
use PDOException;

class Database
{
    public static function connect(): PDO
    {
        $host = $_ENV['DB_HOST'];
        $database = $_ENV['DB_NAME'];

        $dsn = "sqlsrv:Server={$host};Database={$database};TrustServerCertificate=true";

        try {
            return new PDO($dsn);
        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Erro ao conectar ao banco de dados',
                'error' => $e->getMessage()
            ]);

            exit;
        }
    }
}