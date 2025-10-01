<?php

namespace Application\UseCase;

use Domain\Repository\DocenteRepositoryInterface;

class ResetPasswordUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function requestReset(string $email): string
    {
        $docente = $this->repository->findByEmail($email);
        
        if (!$docente) {
            throw new \Exception("Email no encontrado");
        }

        $token = bin2hex(random_bytes(32));
        $expiry = new \DateTime('+1 hour');
        
        $docente->setResetToken($token);
        $docente->setResetTokenExpiry($expiry);
        
        $this->repository->update($docente);

        return $token;
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        $docente = $this->repository->findByResetToken($token);
        
        if (!$docente) {
            throw new \Exception("Token inválido o expirado");
        }

        $docente->setPassword($newPassword);
        $docente->setResetToken(null);
        $docente->setResetTokenExpiry(null);
        
        return $this->repository->update($docente);
    }
}