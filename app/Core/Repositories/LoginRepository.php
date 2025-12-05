<?php

namespace App\Core\Repositories;

use App\Core\Interfaces\Repositories\ILoginRepository;
use App\Models\User;

class LoginRepository implements ILoginRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}

