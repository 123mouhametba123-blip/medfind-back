<?php

namespace App\Http\Controllers\Api\Pharmacy;

use App\Http\Controllers\Controller;
use App\Http\Requests\DutyPeriodRequest;
use App\Http\Resources\DutyPeriodResource;
use App\Models\DutyPeriod;
use Illuminate\Http\Request;

class DutyPeriodController extends Controller
{
    // GET /api/pharmacy/duty-periods
    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        $periodes = DutyPeriod::where('pharmacy_id', $pharmacy->id)
            ->orderBy('starts_at')
            ->get();

        return DutyPeriodResource::collection($periodes);
    }

    // POST /api/pharmacy/duty-periods
    public function store(DutyPeriodRequest $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        $periode = DutyPeriod::create([
            'pharmacy_id' => $pharmacy->id,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
        ]);

        return (new DutyPeriodResource($periode))
            ->response()
            ->setStatusCode(201);
    }

    // DELETE /api/pharmacy/duty-periods/{id}
    public function destroy(Request $request, DutyPeriod $dutyPeriod)
    {
        // Une pharmacie ne supprime que ses propres périodes de garde
        if ($dutyPeriod->pharmacy->user_id != $request->user()->id) {
            return response()->json(['message' => 'Cette garde ne vous appartient pas.'], 403);
        }

        $dutyPeriod->delete();

        return response()->json(['message' => 'Période de garde supprimée.']);
    }
}
