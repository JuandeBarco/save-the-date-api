<?php

namespace App\Core\Interfaces\Services;

use Illuminate\Support\Collection;

interface IPlanService
{
    public function getAllPlans(): Collection;
}

