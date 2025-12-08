<?php

namespace App\Http\Controllers\Api\V1\Plans;

use App\Core\Interfaces\Services\IPlanService;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\PlanResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    use ApiResponse;

    protected IPlanService $planService;

    public function __construct(IPlanService $planService)
    {
        $this->planService = $planService;
    }

    public function index(): JsonResponse
    {
        $plans = $this->planService->getAllPlans();
        
        return $this->success(
            PlanResource::collection($plans),
            'Planes obtenidos exitosamente',
            200
        );
    }
}

