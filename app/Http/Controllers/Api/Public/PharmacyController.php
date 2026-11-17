<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PharmacyResource;
use App\Models\Pharmacy;

class PharmacyController extends Controller
{
    // GET /api/pharmacies/{id}
    // Fiche d'une pharmacie validée avec son stock
    public function show(Pharmacy $pharmacy)
    {
        // Une pharmacie non validée reste invisible du public
        if (!$pharmacy->is_approved) {
            return response()->json(['message' => 'Pharmacie introuvable.'], 404);
        }

        $pharmacy->load(['user', 'stocks.medicine']);

        return new PharmacyResource($pharmacy);
    }
}
