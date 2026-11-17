<?php

namespace Tests\Feature;

use App\Models\DutyPeriod;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DutyPeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_pharmacie_declare_une_periode_de_garde(): void
    {
        $pharmacy = Pharmacy::factory()->create();
        Sanctum::actingAs($pharmacy->user);

        $this->postJson('/api/pharmacy/duty-periods', [
            'starts_at' => now()->toDateTimeString(),
            'ends_at' => now()->addHours(8)->toDateTimeString(),
        ])->assertStatus(201);

        $this->assertDatabaseHas('duty_periods', ['pharmacy_id' => $pharmacy->id]);
    }

    public function test_la_fin_doit_etre_apres_le_debut(): void
    {
        $pharmacy = Pharmacy::factory()->create();
        Sanctum::actingAs($pharmacy->user);

        $this->postJson('/api/pharmacy/duty-periods', [
            'starts_at' => now()->addHours(8)->toDateTimeString(),
            'ends_at' => now()->toDateTimeString(),
        ])->assertStatus(422);
    }

    public function test_une_pharmacie_ne_supprime_pas_la_garde_d_une_autre(): void
    {
        $autre = Pharmacy::factory()->create();
        $periode = DutyPeriod::create([
            'pharmacy_id' => $autre->id,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHour(),
        ]);

        $moi = Pharmacy::factory()->create();
        Sanctum::actingAs($moi->user);

        $this->deleteJson('/api/pharmacy/duty-periods/' . $periode->id)->assertStatus(403);
    }

    public function test_le_filtre_de_garde_ne_montre_que_les_pharmacies_de_garde(): void
    {
        $medicine = Medicine::factory()->create(['name' => 'Amoxicilline 500mg']);

        $deGarde = Pharmacy::factory()->create(['is_approved' => true]);
        $pasDeGarde = Pharmacy::factory()->create(['is_approved' => true]);

        Stock::create(['pharmacy_id' => $deGarde->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 2500]);
        Stock::create(['pharmacy_id' => $pasDeGarde->id, 'medicine_id' => $medicine->id, 'quantity' => 5, 'price' => 2400]);

        DutyPeriod::create([
            'pharmacy_id' => $deGarde->id,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHour(),
        ]);

        $response = $this->getJson('/api/search?q=amoxicilline&on_duty=1');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.pharmacy.id', $deGarde->id)
            ->assertJsonPath('data.0.pharmacy.is_on_duty', true);
    }
}
