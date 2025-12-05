<?php

namespace App\Core\Interfaces\Services;

use App\Models\User;

interface IRegisterService
{
    public function register(array $data): User;
}
