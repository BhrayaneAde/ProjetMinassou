<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Assurance;
use App\Models\Paiement;

class UpdateMontantRestant extends Command
{
    protected $signature = 'assurance:update-montant-restant';
    protected $description = 'Met à jour le montant_restant pour toutes les assurances';

    public function handle()
    {
        $this->info('Mise à jour du montant_restant pour toutes les assurances...');
<<<<<<< HEAD

        $assurances = Assurance::all();
        $bar = $this->output->createProgressBar($assurances->count());

=======
        
        $assurances = Assurance::all();
        $bar = $this->output->createProgressBar($assurances->count());
        
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
        foreach ($assurances as $assurance) {
            // Calculer le total des paiements confirmés
            $totalPaid = Paiement::where('assurance_id', $assurance->id)
                ->where('status', 'completed')
                ->sum('montant');
<<<<<<< HEAD

            // Calculer le montant restant
            $montantRestant = max(0, $assurance->montant - $totalPaid);

            // Mettre à jour l'assurance
            $assurance->update(['montant_restant' => $montantRestant]);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Mise à jour terminée avec succès!');

        return 0;
    }
}
=======
            
            // Calculer le montant restant
            $montantRestant = max(0, $assurance->montant - $totalPaid);
            
            // Mettre à jour l'assurance
            $assurance->update(['montant_restant' => $montantRestant]);
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('Mise à jour terminée avec succès!');
        
        return 0;
    }
}
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
