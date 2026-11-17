<?php

namespace Database\Seeders;

use App\Models\DutyPeriod;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Comptes de test (mot de passe : password)
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@mediproxi.sn',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Awa Diop',
            'email' => 'patient@mediproxi.sn',
            'password' => 'password',
            'role' => 'patient',
        ]);

        // Catalogue : nom commercial, DCI, dosage, forme, prix de base, ordonnance ?
        $catalogue = [
            ['name' => 'Doliprane 1000mg', 'generic_name' => 'Paracétamol', 'dosage' => '1000 mg', 'form' => 'comprimé', 'price' => 1200, 'prescription' => false],
            ['name' => 'Paracétamol 500mg', 'generic_name' => 'Paracétamol', 'dosage' => '500 mg', 'form' => 'comprimé', 'price' => 600, 'prescription' => false],
            ['name' => 'Amoxicilline 500mg', 'generic_name' => 'Amoxicilline', 'dosage' => '500 mg', 'form' => 'gélule', 'price' => 2500, 'prescription' => true],
            ['name' => 'Ibuprofène 400mg', 'generic_name' => 'Ibuprofène', 'dosage' => '400 mg', 'form' => 'comprimé', 'price' => 1500, 'prescription' => false],
            ['name' => 'Coartem (antipaludéen)', 'generic_name' => 'Artéméther/Luméfantrine', 'dosage' => '20/120 mg', 'form' => 'comprimé', 'price' => 3500, 'prescription' => true],
            ['name' => 'Vitamine C 500mg', 'generic_name' => 'Acide ascorbique', 'dosage' => '500 mg', 'form' => 'comprimé', 'price' => 1800, 'prescription' => false],
            ['name' => 'Sérum de réhydratation orale', 'generic_name' => 'Sels de réhydratation', 'dosage' => '1 sachet', 'form' => 'poudre', 'price' => 500, 'prescription' => false],
            ['name' => 'Spasfon', 'generic_name' => 'Phloroglucinol', 'dosage' => '80 mg', 'form' => 'comprimé', 'price' => 2200, 'prescription' => false],
        ];

        $medicines = [];
        foreach ($catalogue as $ligne) {
            $medicines[$ligne['name']] = Medicine::create([
                'name' => $ligne['name'],
                'generic_name' => $ligne['generic_name'],
                'dosage' => $ligne['dosage'],
                'form' => $ligne['form'],
                'requires_prescription' => $ligne['prescription'],
            ]);
        }

        // Pharmacies de démonstration : quartiers de Dakar + coordonnées GPS
        $pharmacies = [
            [
                'name' => 'Pharmacie Teranga', 'address' => 'Avenue Cheikh Anta Diop',
                'neighborhood' => 'Point E', 'city' => 'Dakar', 'phone' => '771111111',
                'latitude' => 14.6937, 'longitude' => -17.4570, 'approved' => true,
            ],
            [
                'name' => 'Pharmacie du Marché', 'address' => 'Rue du Marché',
                'neighborhood' => 'Centre', 'city' => 'Thiès', 'phone' => '772222222',
                'latitude' => 14.7910, 'longitude' => -16.9256, 'approved' => true,
            ],
            [
                'name' => 'Pharmacie Nouvelle', 'address' => 'Route de Rufisque',
                'neighborhood' => 'Grand Yoff', 'city' => 'Dakar', 'phone' => '773333333',
                'latitude' => 14.7290, 'longitude' => -17.4620, 'approved' => false,
            ],
            [
                'name' => 'Pharmacie du Rail', 'address' => 'Avenue Malick Sy',
                'neighborhood' => 'Plateau', 'city' => 'Dakar', 'phone' => '774444444',
                'latitude' => 14.6708, 'longitude' => -17.4381, 'approved' => true,
            ],
            [
                'name' => 'Pharmacie de la Médina', 'address' => 'Rue 22, Médina',
                'neighborhood' => 'Médina', 'city' => 'Dakar', 'phone' => '775555555',
                'latitude' => 14.6800, 'longitude' => -17.4500, 'approved' => true,
            ],
        ];

        $creees = [];
        $i = 1;

        foreach ($pharmacies as $p) {
            $owner = User::create([
                'name' => 'Gérant ' . $p['name'],
                'email' => 'pharmacie' . $i . '@mediproxi.sn',
                'phone' => $p['phone'],
                'password' => 'password',
                'role' => 'pharmacy',
            ]);

            $pharmacy = Pharmacy::create([
                'user_id' => $owner->id,
                'name' => $p['name'],
                'address' => $p['address'],
                'neighborhood' => $p['neighborhood'],
                'city' => $p['city'],
                'phone' => $p['phone'],
                'latitude' => $p['latitude'],
                'longitude' => $p['longitude'],
                'is_approved' => $p['approved'],
            ]);

            // Seules les pharmacies validées ont du stock au départ
            if ($p['approved']) {
                foreach ($catalogue as $ligne) {
                    Stock::create([
                        'pharmacy_id' => $pharmacy->id,
                        'medicine_id' => $medicines[$ligne['name']]->id,
                        'quantity' => rand(0, 40),
                        'price' => $ligne['price'] + rand(0, 4) * 100,
                    ]);
                }
            }

            $creees[$p['name']] = $pharmacy;
            $i++;
        }

        // Une pharmacie de garde en ce moment (Pharmacie Teranga)
        DutyPeriod::create([
            'pharmacy_id' => $creees['Pharmacie Teranga']->id,
            'starts_at' => now()->subHours(2),
            'ends_at' => now()->addHours(6),
        ]);
    }
}
