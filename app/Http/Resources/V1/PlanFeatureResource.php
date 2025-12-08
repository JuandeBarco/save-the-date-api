<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanFeatureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = [
            'text' => $this->text,
            'icon' => $this->icon,
        ];
        
        // Solo agregar highlight si es true
        if ($this->highlight) {
            $result['highlight'] = true;
        }
        
        return $result;
    }
}

