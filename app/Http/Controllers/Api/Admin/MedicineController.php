<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicineResource;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    // Catalogue de médicaments géré par l'admin
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:medicines,name'],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:100'],
            'form' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requires_prescription' => ['boolean'],
        ]);

        $medicine = Medicine::create($data);

        return (new MedicineResource($medicine))->response()->setStatusCode(201);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:medicines,name,' . $medicine->id],
            'generic_name' => ['nullable', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:100'],
            'form' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requires_prescription' => ['boolean'],
        ]);

        $medicine->update($data);

        return new MedicineResource($medicine);
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return response()->json(['message' => 'Médicament supprimé.']);
    }
}
