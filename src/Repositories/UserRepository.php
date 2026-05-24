<?php

namespace Paulo\ApiTeste\Repositories;

use Paulo\ApiTeste\Database;

class UserRepository
{
    public function findByEmail(string $email): array|false
    {
        $connection = Database::connect();

        $sql = "
            SELECT id, name, email, password
            FROM users
            WHERE email = :email
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'email' => $email
        ]);

        return $statement->fetch();
    }

    public function create(string $name, string $email, string $passwordHash): bool
{
    $connection = Database::connect();

    $sql = "
        INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)
    ";

    $statement = $connection->prepare($sql);

    return $statement->execute([
        'name' => $name,
        'email' => $email,
        'password' => $passwordHash
    ]);
}
}