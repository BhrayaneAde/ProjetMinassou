<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assurance;
use App\Models\Client;
use App\Models\Categorie;
use App\Models\User;
use App\Models\Tarif;

class AssuranceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $clients = Client::all();
        $categories = Categorie::all()->keyBy('name');

        if (!$user || $clients->isEmpty() || $categories->isEmpty()) {
            return; // prerequisites must be seeded first
        }

        // Ensure baseline categories exist
        $catAuto = $categories->get('Auto') ?: Categorie::firstOrCreate(['name' => 'Auto']);
        $catMoto = $categories->get('Moto') ?: Categorie::firstOrCreate(['name' => 'Moto']);
        $catUtilitaire = $categories->get('Utilitaire') ?: Categorie::firstOrCreate(['name' => 'Utilitaire']);

        $durees = ['1MOIS','3MOIS','6MOIS','1ANS','5JOURS','10JOURS','20JOURS'];
        $types  = ['COMMERCIAL','ADMINISTRATIF','INTERMEDIAIRE','TIERS ETENDU'];
        // Tarifs utilisent 'essence'/'diesel' en minuscule
        $carbus = ['essence','diesel','essence'];

        $resolveMontant = function(int $categorieId, string $duree, string $caburant, string $type, int $puissance, ?string $place = null, ?string $poids = null): string {
            $query = Tarif::where('categorie_id', $categorieId)
                ->where('duree', $duree)
                ->where('caburant', strtolower($caburant))
                ->where('type', $type);

            if (is_null($place)) { $query->whereNull('place'); } else { $query->where('place', $place); }
            if (is_null($poids)) { $query->whereNull('poids'); } else { $query->where('poids', $poids); }

            $tarifs = $query->get();
            foreach ($tarifs as $tarif) {
                $itv = $tarif->interval_puissance;
                if (preg_match('/(\d+)CV-(\d+)CV/', $itv, $m)) {
                    $min = (int)$m[1]; $max = (int)$m[2];
                    if ($puissance >= $min && $puissance <= $max) return (string)$tarif->montant;
                } elseif (preg_match('/^(\d+)CV$/', $itv, $m)) {
                    if ($puissance === (int)$m[1]) return (string)$tarif->montant;
                } elseif (preg_match('/^(\d+)CV\+?$/', $itv, $m)) {
                    if ($puissance >= (int)$m[1]) return (string)$tarif->montant;
                }
            }
            return '0';
        };

        $counter = 1;
        foreach ($clients as $client) {
            // pick category per client
            $cat = [$catAuto, $catMoto, $catUtilitaire][$counter % 3];
            $pui = 3 + $counter; // CV numeric
            $montant = $resolveMontant($cat->id, $durees[$counter % count($durees)], $carbus[$counter % count($carbus)], $types[$counter % count($types)], $pui);

            // first policy
            Assurance::firstOrCreate(
                [
                    'code' => sprintf('POL-%04d-A', $counter),
                    'client_id' => $client->id,
                    'categorie_id' => $cat->id,
                    'user_id' => $user->id,
                ],
                [
                    'type' => $types[$counter % count($types)],
                    'caburant' => $carbus[$counter % count($carbus)],
                    'puissance' => $pui . 'CV',
                    'duree' => $durees[$counter % count($durees)],
                    'immatricule' => 'AA-' . str_pad((string)$counter, 3, '0', STR_PAD_LEFT) . '-BB',
                    'annerFiscal' => (string) now()->year,
                    'echeance' => now()->addMonths(1 + ($counter % 6))->toDateString(),
                    'method_epargne' => 'mensuel',
                    'montant' => $montant,
                    'status' => 'enCours',
                    'place' => (string) (2 + ($counter % 5)),
                    'poids' => (1000 + ($counter * 50)) . 'kg',
                ]
            );

            // optional second policy with another category
            $cat2 = [$catMoto, $catUtilitaire, $catAuto][$counter % 3];
            $pui2 = 4 + $counter;
            $montant2 = $resolveMontant($cat2->id, $durees[($counter + 2) % count($durees)], $carbus[($counter + 1) % count($carbus)], $types[($counter + 1) % count($types)], $pui2);
            Assurance::firstOrCreate(
                [
                    'code' => sprintf('POL-%04d-B', $counter),
                    'client_id' => $client->id,
                    'categorie_id' => $cat2->id,
                    'user_id' => $user->id,
                ],
                [
                    'type' => $types[($counter + 1) % count($types)],
                    'caburant' => $carbus[($counter + 1) % count($carbus)],
                    'puissance' => $pui2 . 'CV',
                    'duree' => $durees[($counter + 2) % count($durees)],
                    'immatricule' => 'ZZ-' . str_pad((string)$counter, 3, '0', STR_PAD_LEFT) . '-YY',
                    'annerFiscal' => (string) now()->year,
                    'echeance' => now()->addMonths(2 + ($counter % 6))->toDateString(),
                    'method_epargne' => 'hebdomadaire',
                    'montant' => $montant2,
                    'status' => 'enCours',
                    'place' => (string) (2 + ($counter % 5)),
                    'poids' => (1100 + ($counter * 55)) . 'kg',
                ]
            );

            $counter++;
        }
    }
}
