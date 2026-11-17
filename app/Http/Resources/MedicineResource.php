<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'generic_name' => $this->generic_name,
            'dosage' => $this->dosage,
            'form' => $this->form,
            'description' => $this->description,
            'requires_prescription' => $this->requires_prescription,
        ];
    }
}
