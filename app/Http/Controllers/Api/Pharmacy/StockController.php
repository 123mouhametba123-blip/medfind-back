<?php

namespace App\Http\Controllers\Api\Pharmacy;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockRequest;
use App\Http\Resources\StockResource;
use App\Models\Stock;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StockController extends Controller
{
    // Liste du stock de MA pharmacie
    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        $stocks = Stock::with('medicine')
            ->where('pharmacy_id', $pharmacy->id)
            ->get()
            ->sortBy(function ($stock) {
                return $stock->medicine->name;
            })
            ->values();

        return StockResource::collection($stocks);
    }

    // Ajouter (ou remplacer) une ligne de stock
    public function store(StockRequest $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        if (!$pharmacy->is_approved) {
            return response()->json([
                'message' => "Votre pharmacie doit d'abord être validée par un administrateur.",
            ], 403);
        }

        // S'il existe déjà une ligne, on garde les anciennes valeurs pour l'historique
        $existing = Stock::where('pharmacy_id', $pharmacy->id)
            ->where('medicine_id', $request->medicine_id)
            ->first();

        $oldQuantity = $existing ? $existing->quantity : null;
        $oldPrice = $existing ? $existing->price : null;

        $stock = Stock::updateOrCreate(
            ['pharmacy_id' => $pharmacy->id, 'medicine_id' => $request->medicine_id],
            ['quantity' => $request->quantity, 'price' => $request->price]
        );

        $stock->load('medicine');

        $this->recordHistory(
            $request,
            $pharmacy->id,
            $stock->id,
            $stock->medicine->name,
            $oldQuantity,
            $stock->quantity,
            $oldPrice,
            $stock->price
        );

        return (new StockResource($stock))
            ->response()
            ->setStatusCode(201);
    }

    public function update(StockRequest $request, Stock $stock)
    {
        if (!Gate::allows('manage', $stock)) {
            return response()->json(['message' => 'Ce stock ne vous appartient pas.'], 403);
        }

        $oldQuantity = $stock->quantity;
        $oldPrice = $stock->price;

        $stock->update([
            'quantity' => $request->quantity,
            'price' => $request->price,
        ]);

        $stock->load('medicine');

        $this->recordHistory(
            $request,
            $stock->pharmacy_id,
            $stock->id,
            $stock->medicine->name,
            $oldQuantity,
            $stock->quantity,
            $oldPrice,
            $stock->price
        );

        return new StockResource($stock);
    }

    public function destroy(Request $request, Stock $stock)
    {
        if (!Gate::allows('manage', $stock)) {
            return response()->json(['message' => 'Ce stock ne vous appartient pas.'], 403);
        }

        $stock->load('medicine');

        // On note la suppression dans l'historique avant de supprimer la ligne
        $this->recordHistory(
            $request,
            $stock->pharmacy_id,
            $stock->id,
            $stock->medicine->name,
            $stock->quantity,
            null,
            $stock->price,
            null
        );

        $stock->delete();

        return response()->json(['message' => 'Ligne de stock supprimée.']);
    }

    // Enregistre une ligne d'historique
    private function recordHistory($request, $pharmacyId, $stockId, $medicineName, $oldQuantity, $newQuantity, $oldPrice, $newPrice): void
    {
        StockHistory::create([
            'stock_id' => $stockId,
            'pharmacy_id' => $pharmacyId,
            'user_id' => $request->user()->id,
            'medicine_name' => $medicineName,
            'old_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'old_price' => $oldPrice,
            'new_price' => $newPrice,
        ]);
    }
}
