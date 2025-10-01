<?php

namespace Application\UseCase;

use Domain\Repository\DocenteRepositoryInterface;

class DeleteDocenteUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): bool
    {
        $docente = $this->repository->findById($id);
        
        if (!$docente) {
            throw new \Exception("Docente no encontrado");
        }

        return $this->repository->delete($id);
    }
}