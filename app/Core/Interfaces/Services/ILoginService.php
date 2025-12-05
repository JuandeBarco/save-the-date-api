<?php

namespace App\Core\Interfaces\Services;

use App\Models\User;

interface ILoginService
{
    public function login(array $credentials): array;
}

