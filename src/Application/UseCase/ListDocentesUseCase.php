<?php

namespace Application\UseCase;

use Domain\Repository\DocenteRepositoryInterface;

class ListDocentesUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}