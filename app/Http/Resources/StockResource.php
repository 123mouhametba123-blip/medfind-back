<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'price' => $this->price,
            // Distance en km, présente seulement si une position a été envoyée
            'distance' => $this->when($this->distance !== null, function () {
                return round($this->distance, 1);
            }),
            'updated_at' => $this->updated_at,
            'medicine' => new MedicineResource($this->whenLoaded('medicine')),
            'pharmacy' => new PharmacyResource($this->whenLoaded('pharmacy')),
        ];
    }
}
