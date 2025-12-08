<?php

namespace App\Core\Interfaces\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface IPlanRepository
{
    public function getAllWithRelations(): Collection;
}

