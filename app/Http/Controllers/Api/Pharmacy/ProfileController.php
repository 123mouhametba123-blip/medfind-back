<?php

namespace App\Http\Controllers\Api\Pharmacy;

use App\Http\Controllers\Controller;
use App\Http\Resources\PharmacyResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        return new PharmacyResource($pharmacy);
    }

    public function update(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;

        if ($pharmacy == null) {
            return response()->json(['message' => 'Aucune pharmacie liée à ce compte.'], 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'neighborhood' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $pharmacy->update($data);

        return new PharmacyResource($pharmacy);
    }
}
