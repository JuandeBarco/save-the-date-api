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

    public function register(array $data): User
    {
        // Lógica de negocio: hash del password antes de guardar
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // Crear usuario
        return $this->registerRepository->createUser($data);
    }
}
