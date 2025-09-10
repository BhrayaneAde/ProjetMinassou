<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assurance;
use App\Models\Epargne;

class EpargneSeeder extends Seeder
{
    public function run(): void
    {
        $assurance = Assurance::where('code', 'POL-TEST-0001')->first();
        if (!$assurance) {
            return;
        }

        // Crée 4 tranches mensuelles dont 1 déjà payée
        $baseDate = now();
        $montantTotal = (float) $assurance->montant;
        $tranches = 4;
        $parTranche = (int) floor($montantTotal / $tranches);
        $dernier = (int) ($montantTotal - ($parTranche * ($tranches - 1)));

        for ($i = 0; $i < $tranches; $i++) {
            $date = (clone $baseDate)->addMonths($i + 1)->toDateString();
            Epargne::firstOrCreate(
                [
                    'assurance_id' => $assurance->id,
                    'date_paiement' => $date,
                ],
                [
                    'montant' => $i === $tranches - 1 ? $dernier : $parTranche,
                    'statuts' => $i === 0 ? 'Payé' : 'en Attente',
                ]
            );
        }
    }
}
