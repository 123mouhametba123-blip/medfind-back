<?php

namespace Tests\Feature;

use App\Models\Pharmacy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_numero_whatsapp_est_expose_par_l_api(): void
    {
        $pharmacy = Pharmacy::factory()->create(['is_approved' => true, 'phone' => '77 123 45 67']);

        $this->getJson('/api/pharmacies/' . $pharmacy->id)
            ->assertStatus(200)
            ->assertJsonPath('data.whatsapp', '221771234567');
    }

    public function test_les_differents_formats_donnent_le_meme_numero(): void
    {
        $cas = [
            '771234567' => '221771234567',
            '0771234567' => '221771234567',
            '+221 77 123 45 67' => '221771234567',
            '00221771234567' => '221771234567',
        ];

        foreach ($cas as $telephone => $attendu) {
            $pharmacy = new Pharmacy(['phone' => $telephone]);
            $this->assertEquals($attendu, $pharmacy->whatsappNumber());
        }
    }

    public function test_un_numero_invalide_ne_donne_pas_de_lien(): void
    {
        $pharmacy = new Pharmacy(['phone' => '123']);

        $this->assertNull($pharmacy->whatsappNumber());
    }
}
