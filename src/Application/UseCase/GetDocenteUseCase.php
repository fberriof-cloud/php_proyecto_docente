<?php

namespace Application\UseCase;

use Domain\Entity\Docente;
use Domain\Repository\DocenteRepositoryInterface;

class GetDocenteUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): ?Docente
    {
        return $this->repository->findById($id);
    }
}