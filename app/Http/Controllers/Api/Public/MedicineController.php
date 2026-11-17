<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Http\Resources\StockResource;
use App\Models\Medicine;
use App\Models\Stock;

class MedicineController extends Controller
{
    // GET /api/medicines/{id}
    // Fiche d'un médicament
    public function show(Medicine $medicine)
    {
        return new MedicineResource($medicine);
    }

    // GET /api/medicines/{id}/availability
    // Toutes les pharmacies validées qui déclarent ce médicament en stock
    public function availability(Medicine $medicine)
    {
        $stocks = Stock::with(['medicine', 'pharmacy'])
            ->where('medicine_id', $medicine->id)
            ->where('quantity', '>', 0)
            ->whereHas('pharmacy', function ($query) {
                $query->where('is_approved', true);
            })
            ->orderBy('price')
            ->get();

        return StockResource::collection($stocks);
    }
}
