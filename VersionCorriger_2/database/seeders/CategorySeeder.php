<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Create common categories used by Assurance with fixed amounts
        $categories = [
            ['name' => 'Auto', 'montant' => 150000],
            ['name' => 'Moto', 'montant' => 30000],
            ['name' => 'Utilitaire', 'montant' => 200000],
            ['name' => 'Camion', 'montant' => 350000],
            ['name' => 'Bus', 'montant' => 280000],
            ['name' => 'Tracteur', 'montant' => 180000],
        ];

        foreach ($categories as $cat) {
            Categorie::firstOrCreate(
                ['name' => $cat['name']],
                ['montant' => $cat['montant']]
            );
        }
    }
}
