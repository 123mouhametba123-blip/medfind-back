<?php

namespace App\Http\Controllers\Api\Pharmacy;

use App\Http\Controllers\Controller;
use App\Http\Resources\StockHistoryResource;
use App\Models\StockHistory;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    // GET /api/pharmacy/stock-history
    // Historique du stock de MA pharmacie, du plus récent au plus ancien
    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        $histories = StockHistory::with('user')
            ->where('pharmacy_id', $pharmacy->id)
            ->latest()
            ->get();

        return StockHistoryResource::collection($histories);
    }
}
