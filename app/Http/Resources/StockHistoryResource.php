<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'medicine_name' => $this->medicine_name,
            'old_quantity' => $this->old_quantity,
            'new_quantity' => $this->new_quantity,
            'old_price' => $this->old_price,
            'new_price' => $this->new_price,
            'user' => $this->whenLoaded('user', function () {
                return $this->user ? $this->user->name : 'Utilisateur supprimé';
            }),
            'created_at' => $this->created_at,
        ];
    }
}
