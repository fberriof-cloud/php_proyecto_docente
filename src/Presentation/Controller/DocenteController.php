<?php


namespace Presentation\Controller;

use Application\UseCase\CreateDocenteUseCase;
use Application\UseCase\GetDocenteUseCase;
use Application\UseCase\ListDocentesUseCase;
use Application\UseCase\UpdateDocenteUseCase;
use Application\UseCase\DeleteDocenteUseCase;

class DocenteController
{
    private CreateDocenteUseCase $createUseCase;
    private GetDocenteUseCase $getUseCase;
    private ListDocentesUseCase $listUseCase;
    private UpdateDocenteUseCase $updateUseCase;
    private DeleteDocenteUseCase $deleteUseCase;

    public function __construct(
        CreateDocenteUseCase $createUseCase,
        GetDocenteUseCase $getUseCase,
        ListDocentesUseCase $listUseCase,
        UpdateDocenteUseCase $updateUseCase,
        DeleteDocenteUseCase $deleteUseCase
    ) {
        $this->createUseCase = $createUseCase;
        $this->getUseCase = $getUseCase;
        $this->listUseCase = $listUseCase;
        $this->updateUseCase = $updateUseCase;
        $this->deleteUseCase = $deleteUseCase;
    }

    public function create(): void
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            $docente = $this->createUseCase->execute($data);
            
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'data' => $docente->toArray(),
                'message' => 'Docente creado exitosamente'
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getById(int $id): void
    {
        try {
            $docente = $this->getUseCase->execute($id);
            
            if (!$docente) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Docente no encontrado'
                ]);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $docente->toArray()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getAll(): void
    {
        try {
            $docentes = $this->listUseCase->execute();
            
            $data = array_map(function($docente) {
                return $docente->toArray();
            }, $docentes);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $data,
                'count' => count($data)
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            $result = $this->updateUseCase->execute($id, $data);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Docente actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function delete(int $id): void
    {
        try {
            $this->deleteUseCase->execute($id);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Docente eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}