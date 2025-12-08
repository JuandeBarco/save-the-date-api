<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $price = $this->price;
        
        // Formatear precio: si es null, mostrar "Agenda", sino formatear con $
        $priceValue = $price && $price->price !== null 
            ? '$' . number_format($price->price, 0, '.', '') 
            : '¡Contáctanos!';
        
        // Currency solo si hay precio
        $currency = ($price && $price->price !== null && $price->currency) 
            ? $price->currency 
            : '';
        
        // isPopular solo si es true, sino no incluirlo
        $result = [
            'id' => $this->slug,
            'subtitle' => $this->name,
            'price' => $priceValue,
            'currency' => $currency,
            'description' => $this->description,
            'buttonText' => $this->button_text,
            'features' => PlanFeatureResource::collection($this->features),
        ];
        
        // Solo agregar isPopular si es true
        if ($this->isPopular) {
            $result['isPopular'] = true;
        }
        
        return $result;
    }
}

