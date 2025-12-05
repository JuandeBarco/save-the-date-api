<?php

namespace App\Core\Interfaces\Repositories;

use App\Models\User;

interface ILoginRepository
{
    public function findByEmail(string $email): ?User;
}

