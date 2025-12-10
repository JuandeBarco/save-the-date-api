<?php

namespace App\Core\Services;

use App\Core\Interfaces\Repositories\IRegisterRepository;
use App\Core\Interfaces\Services\IRegisterService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterService implements IRegisterService
{
    protected IRegisterRepository $registerRepository;

    public function __construct(IRegisterRepository $registerRepository)
    {
        $this->registerRepository = $registerRepository;
    }

    public function register(array $data): array
    {
        // Lógica de negocio: hash del password antes de guardar
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Crear usuario
        $user = $this->registerRepository->createUser($data);
        
        // Generar token con Sanctum (auto-login después del registro)
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
