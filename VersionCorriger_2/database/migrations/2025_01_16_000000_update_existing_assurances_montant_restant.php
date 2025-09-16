<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Assurance;
use App\Models\Paiement;

return new class extends Migration
{
    public function up(): void
    {
        // Mettre à jour le montant_restant pour toutes les assurances existantes
        $assurances = Assurance::all();
        
        foreach ($assurances as $assurance) {
            // Calculer le total des paiements confirmés pour cette assurance
            $totalPaid = Paiement::where('assurance_id', $assurance->id)
                ->where('status', 'completed')
                ->sum('montant');
            
            // Calculer le montant restant
            $montantRestant = max(0, $assurance->montant - $totalPaid);
            
            // Mettre à jour l'assurance
            $assurance->update(['montant_restant' => $montantRestant]);
        }
    }

    public function down(): void
    {
        // Remettre montant_restant à null pour toutes les assurances
        Assurance::query()->update(['montant_restant' => null]);
    }
};