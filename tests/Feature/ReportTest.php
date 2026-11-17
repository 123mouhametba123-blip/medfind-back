<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Report;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private function unStock(): Stock
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create();

        return Stock::create([
            'pharmacy_id' => $pharmacy->id,
            'medicine_id' => $medicine->id,
            'quantity' => 5,
            'price' => 1000,
        ]);
    }

    public function test_un_visiteur_peut_signaler_sans_compte(): void
    {
        $stock = $this->unStock();

        $this->postJson('/api/reports', [
            'stock_id' => $stock->id,
            'reason' => 'Le prix affiché est faux.',
        ])->assertStatus(201);

        $this->assertDatabaseHas('reports', [
            'stock_id' => $stock->id,
            'user_id' => null,
            'status' => 'ouvert',
        ]);
    }

    public function test_un_utilisateur_connecte_est_enregistre(): void
    {
        $stock = $this->unStock();
        $patient = User::factory()->create(['role' => 'patient']);
        Sanctum::actingAs($patient);

        $this->postJson('/api/reports', [
            'stock_id' => $stock->id,
            'reason' => 'Stock épuisé en réalité.',
        ])->assertStatus(201);

        $this->assertDatabaseHas('reports', ['stock_id' => $stock->id, 'user_id' => $patient->id]);
    }

    public function test_un_signalement_sans_raison_est_refuse(): void
    {
        $stock = $this->unStock();

        $this->postJson('/api/reports', ['stock_id' => $stock->id, 'reason' => ''])
            ->assertStatus(422);
    }

    public function test_l_admin_consulte_et_traite_un_signalement(): void
    {
        $stock = $this->unStock();
        $report = Report::create(['stock_id' => $stock->id, 'reason' => 'Erreur', 'status' => 'ouvert']);

        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $this->getJson('/api/admin/reports?status=ouvert')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->patchJson('/api/admin/reports/' . $report->id . '/resolve')
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'traité');
    }

    public function test_un_patient_n_accede_pas_aux_signalements(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'patient']));

        $this->getJson('/api/admin/reports')->assertStatus(403);
    }
}
