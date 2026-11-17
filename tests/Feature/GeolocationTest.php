<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeolocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_resultats_sont_tries_par_distance(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Doliprane 1000mg']);

        // Proche du point envoyé (Plateau, Dakar)
        $proche = Pharmacy::factory()->create([
            'is_approved' => true,
            'latitude' => 14.6700,
            'longitude' => -17.4400,
        ]);

        // Loin (Thiès)
        $loin = Pharmacy::factory()->create([
            'is_approved' => true,
            'latitude' => 14.7900,
            'longitude' => -16.9200,
        ]);

        Stock::create(['pharmacy_id' => $proche->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1200]);
        Stock::create(['pharmacy_id' => $loin->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 1000]);

        $response = $this->getJson('/api/search?q=doliprane&latitude=14.6928&longitude=-17.4467');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.pharmacy.id', $proche->id);

        $this->assertNotNull($response->json('data.0.distance'));
    }

    public function test_sans_position_il_n_y_a_pas_de_distance(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Paracétamol 500mg']);
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        Stock::create(['pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 600]);

        $this->getJson('/api/search?q=paracétamol')
            ->assertStatus(200)
            ->assertJsonMissingPath('data.0.distance');
    }
}
