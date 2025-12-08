<?php

namespace App\Core\Repositories;

use App\Core\Interfaces\Repositories\IPlanRepository;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Collection;

class PlanRepository implements IPlanRepository
{
    public function getAllWithRelations(): Collection
    {
        return Plan::with(['price', 'features'])
            ->orderBy('id')
            ->get();
    }
}

