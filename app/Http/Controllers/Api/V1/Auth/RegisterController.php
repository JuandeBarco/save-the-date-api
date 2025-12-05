<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Core\Interfaces\Services\IRegisterService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\UserResource;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    protected IRegisterService $registerService;

    public function __construct(IRegisterService $registerService)
    {
        $this->registerService = $registerService;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->registerService->register($request->validated());
        
        return $this->success(
            new UserResource($user), 
            'User registered successfully', 
            201
        );
    }
}
