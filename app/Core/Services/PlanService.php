<?php

namespace App\Core\Services;

use App\Core\Interfaces\Repositories\IPlanRepository;
use App\Core\Interfaces\Services\IPlanService;
use Illuminate\Support\Collection;

class PlanService implements IPlanService
{
    protected IPlanRepository $planRepository;

    public function __construct(IPlanRepository $planRepository)
    {
        $this->planRepository = $planRepository;
    }

    public function getAllPlans(): Collection
    {
        return $this->planRepository->getAllWithRelations();
    }
}

