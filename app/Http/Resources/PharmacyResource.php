<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'neighborhood' => $this->neighborhood,
            'city' => $this->city,
            'phone' => $this->phone,
            'whatsapp' => $this->whatsappNumber(),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_approved' => $this->is_approved,
            'is_on_duty' => $this->isOnDutyNow(),
            'owner' => $this->whenLoaded('user', function () {
                return ['name' => $this->user->name, 'email' => $this->user->email];
            }),
            // Le stock n'est inclus que si on l'a chargé (page détail pharmacie)
            'stocks' => StockResource::collection($this->whenLoaded('stocks')),
        ];
    }
}
