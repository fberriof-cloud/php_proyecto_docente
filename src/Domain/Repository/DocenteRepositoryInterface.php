<?php
// src/Domain/Repository/DocenteRepositoryInterface.php

namespace Domain\Repository;

use Domain\Entity\Docente;

interface DocenteRepositoryInterface
{
    public function create(Docente $docente): Docente;
    public function findById(int $id): ?Docente;
    public function findByEmail(string $email): ?Docente;
    public function findByResetToken(string $token): ?Docente;
    public function findAll(): array;
    public function update(Docente $docente): bool;
    public function delete(int $id): bool;
}