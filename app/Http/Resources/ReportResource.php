<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reason' => $this->reason,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'user' => $this->whenLoaded('user', function () {
                return $this->user ? $this->user->name : null;
            }),
            'stock' => $this->whenLoaded('stock', function () {
                return [
                    'id' => $this->stock_id,
                    'quantity' => $this->stock ? $this->stock->quantity : null,
                    'medicine' => $this->stock && $this->stock->medicine ? $this->stock->medicine->name : null,
                    'pharmacy' => $this->stock && $this->stock->pharmacy ? $this->stock->pharmacy->name : null,
                ];
            }),
        ];
    }
}
