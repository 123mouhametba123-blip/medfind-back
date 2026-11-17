<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_on_peut_afficher_la_fiche_d_un_medicament(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Doliprane 1000mg']);

        $this->getJson('/api/medicines/' . $medicine->id)
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Doliprane 1000mg');
    }

    public function test_les_disponibilites_ne_montrent_que_les_pharmacies_validees_avec_stock(): void
    {
        $medicine = Medicine::factory()->create();

        $validee = Pharmacy::factory()->create(['is_approved' => true]);
        $enAttente = Pharmacy::factory()->create(['is_approved' => false]);
        $rupture = Pharmacy::factory()->create(['is_approved' => true]);

        Stock::create(['pharmacy_id' => $validee->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1200]);
        Stock::create(['pharmacy_id' => $enAttente->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1000]);
        Stock::create(['pharmacy_id' => $rupture->id, 'medicine_id' => $medicine->id, 'quantity' => 0, 'price' => 900]);

        $this->getJson('/api/medicines/' . $medicine->id . '/availability')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.pharmacy.id', $validee->id);
    }

    public function test_on_peut_afficher_une_pharmacie_validee_avec_son_stock(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create(['name' => 'Paracétamol 500mg']);

        Stock::create(['pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 600]);

        $this->getJson('/api/pharmacies/' . $pharmacy->id)
            ->assertStatus(200)
            ->assertJsonPath('data.name', $pharmacy->name)
            ->assertJsonCount(1, 'data.stocks');
    }

    public function test_une_pharmacie_non_validee_est_introuvable(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => false]);

        $this->getJson('/api/pharmacies/' . $pharmacy->id)->assertStatus(404);
    }
}
