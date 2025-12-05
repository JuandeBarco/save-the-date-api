<?php

namespace App\Core\Interfaces\Repositories;

use App\Models\User;

interface IRegisterRepository
{
    public function createUser(array $data): User;
}
