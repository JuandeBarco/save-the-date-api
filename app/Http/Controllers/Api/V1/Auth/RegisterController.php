<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Core\Interfaces\Services\IRegisterService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    use ApiResponse;

    protected IRegisterService $registerService;

    public function __construct(IRegisterService $registerService)
    {
        $this->registerService = $registerService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->registerService->register($request->validated());
        
        return $this->success([
            'user' => new UserResource($result['user']),
            'token' => $result['token'],
        ], 'Usuario creado exitosamente', 201);
    }
}
