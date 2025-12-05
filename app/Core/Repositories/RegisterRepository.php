<?php

namespace App\Core\Repositories;

use App\Core\Interfaces\Repositories\IRegisterRepository;
use App\Models\User;

class RegisterRepository implements IRegisterRepository
{
    public function __construct()
    {
        //
    }

    public function createUser(array $data): User
    {
        return User::create($data);
    }
}
