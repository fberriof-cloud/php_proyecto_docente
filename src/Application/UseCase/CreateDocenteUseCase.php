<?php
namespace Application\UseCase;

use Domain\Entity\Docente;
use Domain\Repository\DocenteRepositoryInterface;

class CreateDocenteUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $data): Docente
    {
        $existing = $this->repository->findByEmail($data['email']);
        if ($existing) {
            throw new \Exception("El email ya está registrado");
        }

        $docente = new Docente(
            null,
            $data['nombre'],
            $data['apellidos'],
            $data['email'],
            $data['telefono'],
            $data['blog'],
            $data['profesional'],
            $data['escalafon'],
            $data['idioma'],
            (int)$data['aniosExperiencia'],
            $data['areaTrabajo']
        );

        if (isset($data['password'])) {
            $docente->setPassword($data['password']);
        }

        return $this->repository->create($docente);
    }
}