<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_recherche_ignore_les_pharmacies_non_validees_et_les_ruptures(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Doliprane 1000mg']);

        $validee = Pharmacy::factory()->create(['is_approved' => true, 'city' => 'Dakar']);
        $enAttente = Pharmacy::factory()->create(['is_approved' => false, 'city' => 'Dakar']);
        $rupture = Pharmacy::factory()->create(['is_approved' => true, 'city' => 'Dakar']);

        Stock::create(['pharmacy_id' => $validee->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1200]);
        Stock::create(['pharmacy_id' => $enAttente->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1000]);
        Stock::create(['pharmacy_id' => $rupture->id, 'medicine_id' => $medicine->id, 'quantity' => 0, 'price' => 900]);

        $response = $this->getJson('/api/search?q=doliprane');

        $response->assertStatus(200)->assertJsonCount(1, 'data');
        $this->assertEquals($validee->id, $response->json('data.0.pharmacy.id'));
    }

    public function test_la_recherche_filtre_par_ville(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Paracétamol 500mg']);
        $dakar = Pharmacy::factory()->create(['is_approved' => true, 'city' => 'Dakar']);
        $thies = Pharmacy::factory()->create(['is_approved' => true, 'city' => 'Thiès']);

        Stock::create(['pharmacy_id' => $dakar->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 600]);
        Stock::create(['pharmacy_id' => $thies->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 650]);

        $this->getJson('/api/search?q=paracétamol&city=Thiès')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_la_recherche_trouve_un_medicament_par_son_nom_generique(): void
    {
        $medicine = Medicine::factory()->create([
            'name' => 'Doliprane 1000mg',
            'generic_name' => 'Paracétamol',
        ]);
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);

        Stock::create(['pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1200]);

        $this->getJson('/api/search?q=paracétamol')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.medicine.name', 'Doliprane 1000mg');
    }

    public function test_la_recherche_filtre_par_quartier(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Ibuprofène 400mg']);

        $plateau = Pharmacy::factory()->create(['is_approved' => true, 'neighborhood' => 'Plateau']);
        $medina = Pharmacy::factory()->create(['is_approved' => true, 'neighborhood' => 'Médina']);

        Stock::create(['pharmacy_id' => $plateau->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1500]);
        Stock::create(['pharmacy_id' => $medina->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1600]);

        $this->getJson('/api/search?q=ibuprofène&neighborhood=Plateau')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.pharmacy.neighborhood', 'Plateau');
    }
}
