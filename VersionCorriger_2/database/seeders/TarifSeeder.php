<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tarif;
use App\Models\Categorie;
use App\Models\User;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return; // Users must be seeded first
        }

        // Ensure categories exist
        $categories = Categorie::all()->keyBy('name');
        $auto = $categories->get('Auto') ?: Categorie::firstOrCreate(['name' => 'Auto'], ['montant' => 0]);
        $moto = $categories->get('Moto') ?: Categorie::firstOrCreate(['name' => 'Moto'], ['montant' => 0]);
        $util = $categories->get('Utilitaire') ?: Categorie::firstOrCreate(['name' => 'Utilitaire'], ['montant' => 0]);

        // Common dimensions
        $durees = ['5JOURS','10JOURS','20JOURS','1MOIS','3MOIS','6MOIS','1ANS'];
        $types  = ['ADMINISTRATIF','COMMERCIAL'];
        $carbus = ['essence','diesel'];

        // Helper to create a batch for a category
        $makeBatch = function ($categorieId, $base, $place = null, $poids = null) use ($user, $durees, $types, $carbus) {
            $intervals = [
                ['range' => '1CV-5CV',   'coef' => 1.0],
                ['range' => '6CV-10CV',  'coef' => 1.3],
                ['range' => '11CV+',     'coef' => 1.6],
            ];
            foreach ($durees as $idxD => $duree) {
                foreach ($types as $idxT => $type) {
                    foreach ($carbus as $idxC => $carb) {
                        foreach ($intervals as $k => $itv) {
                            $montant = (int) round($base * (1 + $idxD * 0.05) * (1 + $idxT * 0.2) * (1 + $idxC * 0.1) * $itv['coef']);
                            Tarif::firstOrCreate(
                                [
                                    'categorie_id' => $categorieId,
                                    'user_id' => $user->id,
                                    'interval_puissance' => $itv['range'],
                                    'duree' => $duree,
                                    'caburant' => $carb,
                                    'type' => $type,
                                    'place' => $place,
                                    'poids' => $poids,
                                ],
                                [
                                    'montant' => (string) $montant,
                                ]
                            );
                        }
                    }
                }
            }
        };

        // Seed tariffs per category with different bases
        $makeBatch($auto->id, 150000);
        $makeBatch($moto->id, 30000);
        $makeBatch($util->id, 200000, null, null);

        // Example of place/poids specific (e.g., utilitaire with 5 places or 3500kg)
        $makeBatch($util->id, 220000, '5', null);
        $makeBatch($util->id, 250000, null, '3500kg');
    }
}
