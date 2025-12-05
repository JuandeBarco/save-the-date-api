<?php

namespace App\Core\Services;

use App\Core\Interfaces\Repositories\ILoginRepository;
use App\Core\Interfaces\Services\ILoginService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginService implements ILoginService
{
    protected ILoginRepository $loginRepository;

    public function __construct(ILoginRepository $loginRepository)
    {
        $this->loginRepository = $loginRepository;
    }

    public function login(array $credentials): array
    {
        // Buscar usuario por email
        $user = $this->loginRepository->findByEmail($credentials['email']);

        // Validar credenciales
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new ValidationException(
                validator([], []),
                ['email' => ['The provided credentials are incorrect.']]
            );
        }

        // Generar token con Sanctum
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}

