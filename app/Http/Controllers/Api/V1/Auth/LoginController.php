<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Core\Interfaces\Services\ILoginService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginRequest;
use App\Http\Resources\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use ApiResponse;

    protected ILoginService $loginService;

    public function __construct(ILoginService $loginService)
    {
        $this->loginService = $loginService;
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->loginService->login($request->validated());
            
            return $this->success([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], 'Inicio de sesión exitoso', 200);
        } catch (ValidationException $e) {
            return $this->error(
                'Las credenciales proporcionadas no son correctas. Por favor, verifica tu correo y contraseña.',
                401,
                $e->errors()
            );
        }
    }
}
