<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/database.php';

use Infrastructure\Persistence\MySQLDocenteRepository;
use Application\UseCase\CreateDocenteUseCase;
use Application\UseCase\GetDocenteUseCase;
use Application\UseCase\ListDocentesUseCase;
use Application\UseCase\UpdateDocenteUseCase;
use Application\UseCase\DeleteDocenteUseCase;
use Application\UseCase\LoginUseCase;
use Application\UseCase\ResetPasswordUseCase;
use Presentation\Controller\DocenteController;
use Presentation\Controller\AuthController;

$pdo = Database::getConnection();

$repository = new MySQLDocenteRepository($pdo);

$createUseCase = new CreateDocenteUseCase($repository);
$getUseCase = new GetDocenteUseCase($repository);
$listUseCase = new ListDocentesUseCase($repository);
$updateUseCase = new UpdateDocenteUseCase($repository);
$deleteUseCase = new DeleteDocenteUseCase($repository);
$loginUseCase = new LoginUseCase($repository);
$resetPasswordUseCase = new ResetPasswordUseCase($repository);

$docenteController = new DocenteController(
    $createUseCase,
    $getUseCase,
    $listUseCase,
    $updateUseCase,
    $deleteUseCase
);

$authController = new AuthController($loginUseCase, $resetPasswordUseCase);

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$requestUri = strtok($requestUri, '?');

if (preg_match('/^\/api\/docentes$/', $requestUri)) {
    if ($requestMethod === 'GET') {
        $docenteController->getAll();
    } elseif ($requestMethod === 'POST') {
        $docenteController->create();
    }
} elseif (preg_match('/^\/api\/docentes\/(\d+)$/', $requestUri, $matches)) {
    $id = (int)$matches[1];
    
    if ($requestMethod === 'GET') {
        $docenteController->getById($id);
    } elseif ($requestMethod === 'PUT') {
        $docenteController->update($id);
    } elseif ($requestMethod === 'DELETE') {
        $docenteController->delete($id);
    }
} elseif ($requestUri === '/api/auth/login' && $requestMethod === 'POST') {
    $authController->login();
} elseif ($requestUri === '/api/auth/request-reset' && $requestMethod === 'POST') {
    $authController->requestPasswordReset();
} elseif ($requestUri === '/api/auth/reset-password' && $requestMethod === 'POST') {
    $authController->resetPassword();
} else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Ruta no encontrada'
    ]);
}