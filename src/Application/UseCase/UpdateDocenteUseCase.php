<?php
// src/Application/UseCase/UpdateDocenteUseCase.php

namespace Application\UseCase;

use Domain\Repository\DocenteRepositoryInterface;

class UpdateDocenteUseCase
{
    private DocenteRepositoryInterface $repository;

    public function __construct(DocenteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id, array $data): bool
    {
        $docente = $this->repository->findById($id);
        
        if (!$docente) {
            throw new \Exception("Docente no encontrado");
        }

        if (isset($data['nombre'])) $docente->setNombre($data['nombre']);
        if (isset($data['apellidos'])) $docente->setApellidos($data['apellidos']);
        if (isset($data['email'])) $docente->setEmail($data['email']);
        if (isset($data['telefono'])) $docente->setTelefono($data['telefono']);
        if (isset($data['blog'])) $docente->setBlog($data['blog']);
        if (isset($data['profesional'])) $docente->setProfesional($data['profesional']);
        if (isset($data['escalafon'])) $docente->setEscalafon($data['escalafon']);
        if (isset($data['idioma'])) $docente->setIdioma($data['idioma']);
        if (isset($data['aniosExperiencia'])) $docente->setAniosExperiencia($data['aniosExperiencia']);
        if (isset($data['areaTrabajo'])) $docente->setAreaTrabajo($data['areaTrabajo']);

        return $this->repository->update($docente);
    }
}