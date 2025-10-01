<?php

namespace Application\UseCase;

use Domain\Repository\DocenteRepositoryInterface;

class LoginUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $email, string $password): array
    {
        $docente = $this->repository->findByEmail($email);
        
        if (!$docente) {
            throw new \Exception("Credenciales inválidas");
        }

        if (!$docente->verifyPassword($password)) {
            throw new \Exception("Credenciales inválidas");
        }

        $token = bin2hex(random_bytes(32));

        return [
            'docente' => $docente->toArray(),
            'token' => $token
        ];
    }
}