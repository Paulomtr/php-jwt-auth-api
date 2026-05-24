<?php

namespace Paulo\ApiTeste\Services;

use Paulo\ApiTeste\Http\JsonResponse;
use Paulo\ApiTeste\Repositories\UserRepository;

class AuthService
{
    private JwtService $jwtService;
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->jwtService = new JwtService();
        $this->userRepository = new UserRepository();
    }

    public function login(array $body): array
    {
        if (
            empty($body['email']) ||
            empty($body['password'])
        ) {
            return JsonResponse::error(
                'Email e senha são obrigatórios',
                400
            );
        }

        $user = $this->userRepository->findByEmail(
            $body['email']
        );

        if (!$user || !password_verify($body['password'], $user['password'])) {
            return JsonResponse::error(
                'Credenciais inválidas',
                401
            );
        }

        $token = $this->jwtService->generate($user);

        return JsonResponse::success(
            [
                'token' => $token
            ],
            'Login realizado com sucesso'
        );
    }

    public function register(array $body): array
    {
        if (
            empty($body['name']) ||
            empty($body['email']) ||
            empty($body['password'])
        ) {
            return JsonResponse::error(
                'Nome, email e senha são obrigatórios',
                400
            );
        }

        $existingUser = $this->userRepository->findByEmail($body['email']);

        if ($existingUser) {
            return JsonResponse::error(
                'E-mail já cadastrado',
                409
            );
        }

        $passwordHash = password_hash($body['password'], PASSWORD_DEFAULT);

        try {
            $this->userRepository->create(
                $body['name'],
                $body['email'],
                $passwordHash
            );

            return JsonResponse::success(
                [],
                'Usuário cadastrado com sucesso',
                201
            );
        } catch (\PDOException $e) {
            return JsonResponse::error(
                'Erro interno ao cadastrar usuário',
                500
            );
        }
    }
}