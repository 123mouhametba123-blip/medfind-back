<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        // Un compte "pharmacie" crée aussi sa fiche pharmacie (en attente de validation)
        if ($data['role'] == 'pharmacy') {
            Pharmacy::create([
                'user_id' => $user->id,
                'name' => $data['pharmacy_name'],
                'address' => $data['address'],
                'neighborhood' => $data['neighborhood'] ?? null,
                'city' => $data['city'],
                'phone' => $data['phone'] ?? null,
                'is_approved' => false,
            ]);
        }

        $token = $user->createToken('mediproxi')->plainTextToken;

        return response()->json([
            'user' => new UserResource($user->load('pharmacy')),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if ($user == null) {
            return $this->badCredentials();
        }

        if (!Hash::check($request->password, $user->password)) {
            return $this->badCredentials();
        }

        $token = $user->createToken('mediproxi')->plainTextToken;

        return response()->json([
            'user' => new UserResource($user->load('pharmacy')),
            'token' => $token,
        ]);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user()->load('pharmacy'));
    }

    public function logout(Request $request): JsonResponse
    {
        // On supprime uniquement le token utilisé pour cette requête
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté.']);
    }

    private function badCredentials(): JsonResponse
    {
        return response()->json([
            'message' => 'Email ou mot de passe incorrect.',
            'errors' => ['email' => ['Email ou mot de passe incorrect.']],
        ], 422);
    }
}
