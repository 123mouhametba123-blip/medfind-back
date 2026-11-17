<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_patient_ne_peut_pas_ouvrir_l_espace_admin(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'patient']));

        $this->getJson('/api/admin/dashboard')->assertStatus(403);
    }

    public function test_un_visiteur_non_connecte_est_refuse(): void
    {
        $this->getJson('/api/admin/dashboard')->assertStatus(401);
    }

    public function test_un_admin_voit_le_tableau_de_bord(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $this->getJson('/api/admin/dashboard')
            ->assertStatus(200)
            ->assertJsonStructure(['patients', 'pharmacies_approved', 'pharmacies_pending']);
    }

    public function test_une_pharmacie_non_validee_ne_peut_pas_ajouter_de_stock(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => false]);
        $medicine = Medicine::factory()->create();
        Sanctum::actingAs($pharmacy->user);

        $this->postJson('/api/pharmacy/stocks', [
            'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1000,
        ])->assertStatus(403);
    }

    public function test_une_pharmacie_validee_peut_ajouter_du_stock(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create();
        Sanctum::actingAs($pharmacy->user);

        $this->postJson('/api/pharmacy/stocks', [
            'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1000,
        ])->assertStatus(201);

        $this->assertDatabaseHas('stocks', ['pharmacy_id' => $pharmacy->id, 'quantity' => 5]);
    }

    public function test_une_pharmacie_ne_modifie_pas_le_stock_d_une_autre(): void
    {
        $autre = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create();
        $stock = Stock::create([
            'pharmacy_id' => $autre->id, 'medicine_id' => $medicine->id, 'quantity' => 3, 'price' => 500,
        ]);

        $moi = Pharmacy::factory()->create(['is_approved' => true]);
        Sanctum::actingAs($moi->user);

        $this->putJson('/api/pharmacy/stocks/' . $stock->id, ['quantity' => 99, 'price' => 1])
            ->assertStatus(403);
    }

    public function test_l_admin_peut_valider_une_pharmacie(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => false]);
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $this->patchJson('/api/admin/pharmacies/' . $pharmacy->id . '/approve')->assertStatus(200);

        $this->assertTrue($pharmacy->fresh()->is_approved);
    }
}
