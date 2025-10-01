<?php


namespace Presentation\Controller;

use Application\UseCase\LoginUseCase;
use Application\UseCase\ResetPasswordUseCase;

class AuthController
{
    private LoginUseCase $loginUseCase;
    private ResetPasswordUseCase $resetPasswordUseCase;

    public function __construct(
        LoginUseCase $loginUseCase,
        ResetPasswordUseCase $resetPasswordUseCase
    ) {
        $this->loginUseCase = $loginUseCase;
        $this->resetPasswordUseCase = $resetPasswordUseCase;
    }

    public function login(): void
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['email']) || !isset($data['password'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email y password son requeridos'
                ]);
                return;
            }

            $result = $this->loginUseCase->execute($data['email'], $data['password']);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $result,
                'message' => 'Login exitoso'
            ]);
        } catch (\Exception $e) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function requestPasswordReset(): void
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['email'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email es requerido'
                ]);
                return;
            }

            $token = $this->resetPasswordUseCase->requestReset($data['email']);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'token' => $token,
                'message' => 'Token de recuperación generado. En producción se enviaría por email.'
            ]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function resetPassword(): void
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['token']) || !isset($data['newPassword'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Token y newPassword son requeridos'
                ]);
                return;
            }

            $this->resetPasswordUseCase->resetPassword($data['token'], $data['newPassword']);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Contraseña actualizada exitosamente'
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