<?php

namespace Tests\Feature;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_patient_peut_s_inscrire(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Awa Diop',
            'email' => 'awa@test.sn',
            'password' => 'password123',
            'role' => 'patient',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['user' => ['id', 'email', 'role'], 'token']);
    }

    public function test_une_pharmacie_est_creee_en_attente_de_validation(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Moussa Ndiaye',
            'email' => 'moussa@test.sn',
            'password' => 'password123',
            'role' => 'pharmacy',
            'pharmacy_name' => 'Pharmacie Test',
            'address' => 'Rue 10',
            'city' => 'Dakar',
        ])->assertStatus(201);

        $pharmacy = Pharmacy::first();
        $this->assertNotNull($pharmacy);
        $this->assertFalse($pharmacy->is_approved);
    }

    public function test_on_ne_peut_pas_s_inscrire_en_admin(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Pirate',
            'email' => 'pirate@test.sn',
            'password' => 'password123',
            'role' => 'admin',
        ])->assertStatus(422);
    }

    public function test_connexion_correcte_et_incorrecte(): void
    {
        User::factory()->create(['email' => 'a@test.sn', 'password' => 'password123']);

        $this->postJson('/api/login', ['email' => 'a@test.sn', 'password' => 'password123'])
            ->assertStatus(200)
            ->assertJsonStructure(['token']);

        $this->postJson('/api/login', ['email' => 'a@test.sn', 'password' => 'mauvais'])
            ->assertStatus(422);
    }

    public function test_me_demande_une_connexion(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }
}
