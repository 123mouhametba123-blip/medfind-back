<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StockHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_ajout_de_stock_est_historise(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create(['name' => 'Doliprane 1000mg']);
        Sanctum::actingAs($pharmacy->user);

        $this->postJson('/api/pharmacy/stocks', [
            'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1200,
        ])->assertStatus(201);

        $this->assertDatabaseHas('stock_histories', [
            'pharmacy_id' => $pharmacy->id,
            'medicine_name' => 'Doliprane 1000mg',
            'new_quantity' => 10,
            'new_price' => 1200,
        ]);
    }

    public function test_une_modification_est_historisee(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create(['name' => 'Paracétamol 500mg']);
        $stock = Stock::create([
            'pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id, 'quantity' => 10, 'price' => 1200,
        ]);
        Sanctum::actingAs($pharmacy->user);

        $this->putJson('/api/pharmacy/stocks/' . $stock->id, ['quantity' => 5, 'price' => 1300])
            ->assertStatus(200);

        $this->assertDatabaseHas('stock_histories', [
            'old_quantity' => 10,
            'new_quantity' => 5,
            'old_price' => 1200,
            'new_price' => 1300,
        ]);
    }

    public function test_une_suppression_est_historisee(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true]);
        $medicine = Medicine::factory()->create(['name' => 'Ibuprofène 400mg']);
        $stock = Stock::create([
            'pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id, 'quantity' => 7, 'price' => 1500,
        ]);
        Sanctum::actingAs($pharmacy->user);

        $this->deleteJson('/api/pharmacy/stocks/' . $stock->id)->assertStatus(200);

        $this->assertDatabaseHas('stock_histories', [
            'medicine_name' => 'Ibuprofène 400mg',
            'old_quantity' => 7,
            'new_quantity' => null,
        ]);
    }

    public function test_une_pharmacie_ne_voit_que_son_historique(): void
    {
        $medecine = Medicine::factory()->create();

        $moi = Pharmacy::factory()->create(['is_approved' => true]);
        $autre = Pharmacy::factory()->create(['is_approved' => true]);

        Stock::create(['pharmacy_id' => $moi->id, 'medicine_id' => $medecine->id, 'quantity' => 1, 'price' => 100]);
        Stock::create(['pharmacy_id' => $autre->id, 'medicine_id' => $medecine->id, 'quantity' => 1, 'price' => 100]);

        Sanctum::actingAs($moi->user);
        $this->putJson('/api/pharmacy/stocks/' . $moi->stocks()->first()->id, ['quantity' => 3, 'price' => 200]);

        $this->getJson('/api/pharmacy/stock-history')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_un_patient_n_accede_pas_a_l_historique(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'patient']));

        $this->getJson('/api/pharmacy/stock-history')->assertStatus(403);
    }
}
