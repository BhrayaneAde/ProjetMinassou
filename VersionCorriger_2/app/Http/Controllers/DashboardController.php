<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assurance;
use App\Models\Paiement;
use App\Models\Client;

class DashboardController extends Controller
{
    public function getStats()
    {
        // Recalculer tous les montants_restant avant les stats
        $this->updateAllMontantRestant();

        // Paiements par méthode avec détails
        $paiementsMomo = Paiement::with(['assurance.client', 'user'])
            ->where('method_paiement', 'momo')
            ->where('status', 'completed')
            ->get();
        
        $paiementsCash = Paiement::with(['assurance.client', 'user'])
            ->where('method_paiement', 'cash')
            ->where('status', 'completed')
            ->get();

        $totalMomo = $paiementsMomo->sum('montant');
        $totalCash = $paiementsCash->sum('montant');
        $totalPaiements = $totalMomo + $totalCash;
        
        $montantTotalAssurances = Assurance::sum('montant');
        $montantRestantTotal = Assurance::sum('montant_restant');

        // Statistiques par catégorie de paiement
        $statsMomo = [
            'total' => $totalMomo,
            'count' => $paiementsMomo->count(),
            'details' => $paiementsMomo->map(function($p) {
                return [
                    'id' => $p->id,
                    'montant' => $p->montant,
                    'date' => $p->created_at,
                    'client' => $p->assurance->client->nom . ' ' . $p->assurance->client->prenom,
                    'assurance_code' => $p->assurance->code,
                    'phone' => $p->phone,
                    'agent' => $p->user->name ?? 'N/A'
                ];
            })
        ];

        $statsCash = [
            'total' => $totalCash,
            'count' => $paiementsCash->count(),
            'details' => $paiementsCash->map(function($p) {
                return [
                    'id' => $p->id,
                    'montant' => $p->montant,
                    'date' => $p->created_at,
                    'client' => $p->assurance->client->nom . ' ' . $p->assurance->client->prenom,
                    'assurance_code' => $p->assurance->code,
                    'agent' => $p->user->name ?? 'N/A',
                    'validated_by' => $p->validated_by ? \App\Models\User::find($p->validated_by)->name : 'N/A'
                ];
            })
        ];

        return response()->json([
            'paiements_momo' => $statsMomo,
            'paiements_cash' => $statsCash,
            'total_paiements' => $totalPaiements,
            'montant_total_assurances' => $montantTotalAssurances,
            'montant_restant_total' => $montantRestantTotal,
            'resume' => [
                'momo_total' => $totalMomo,
                'cash_total' => $totalCash,
                'grand_total' => $totalPaiements,
                'nb_paiements_momo' => $paiementsMomo->count(),
                'nb_paiements_cash' => $paiementsCash->count()
            ]
        ]);
    }

    public function getClientStats($clientId)
    {
        // Mettre à jour les montants_restant du client
        $assurances = Assurance::where('client_id', $clientId)->get();
        foreach ($assurances as $assurance) {
            $this->updateMontantRestant($assurance->id);
        }

        // Recharger après mise à jour
        $assurances = Assurance::where('client_id', $clientId)->get();
        $montantTotal = $assurances->sum('montant');
        $montantRestant = $assurances->sum('montant_restant');

        // Paiements du client par méthode
        $paiementsMomo = Paiement::whereHas('assurance', function($query) use ($clientId) {
            $query->where('client_id', $clientId);
        })->where('method_paiement', 'momo')
          ->where('status', 'completed')
          ->sum('montant');

        $paiementsCash = Paiement::whereHas('assurance', function($query) use ($clientId) {
            $query->where('client_id', $clientId);
        })->where('method_paiement', 'cash')
          ->where('status', 'completed')
          ->sum('montant');

        return response()->json([
            'montant_total' => $montantTotal,
            'montant_restant' => $montantRestant,
            'paiements_momo' => $paiementsMomo,
            'paiements_cash' => $paiementsCash,
            'total_paiements' => $paiementsMomo + $paiementsCash
        ]);
    }

    /**
     * Obtenir les détails d'un paiement avec informations du payeur
     */
    public function getPaiementDetails($paiementId)
    {
        $paiement = Paiement::with(['assurance.client', 'user', 'assurance.categorie'])
            ->find($paiementId);

        if (!$paiement) {
            return response()->json(['error' => 'Paiement non trouvé'], 404);
        }

        $details = [
            'id' => $paiement->id,
            'montant' => $paiement->montant,
            'method_paiement' => $paiement->method_paiement,
            'status' => $paiement->status,
            'date_paiement' => $paiement->created_at,
            'phone' => $paiement->phone,
            'fedapay_transaction_id' => $paiement->fedapay_transaction_id,
            'client' => [
                'nom' => $paiement->assurance->client->nom,
                'prenom' => $paiement->assurance->client->prenom,
                'email' => $paiement->assurance->client->email,
                'telephone' => $paiement->assurance->client->telephone
            ],
            'assurance' => [
                'code' => $paiement->assurance->code,
                'type' => $paiement->assurance->type,
                'immatricule' => $paiement->assurance->immatricule,
                'categorie' => $paiement->assurance->categorie->nom ?? 'N/A'
            ],
            'agent' => $paiement->user->name ?? 'N/A',
            'validated_by' => $paiement->validated_by ? \App\Models\User::find($paiement->validated_by)->name : null,
            'validated_at' => $paiement->validated_at,
            'admin_notes' => $paiement->admin_notes
        ];

        return response()->json(['paiement' => $details]);
    }

    /**
     * Rechercher des paiements par montant
     */
    public function searchPaiementsByMontant(Request $request)
    {
        $montant = $request->input('montant');
        
        if (!$montant) {
            return response()->json(['error' => 'Montant requis'], 400);
        }

        $paiements = Paiement::with(['assurance.client', 'user'])
            ->where('montant', $montant)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $results = $paiements->map(function($p) {
            return [
                'id' => $p->id,
                'montant' => $p->montant,
                'method_paiement' => $p->method_paiement,
                'date' => $p->created_at,
                'client' => $p->assurance->client->nom . ' ' . $p->assurance->client->prenom,
                'client_phone' => $p->assurance->client->telephone,
                'assurance_code' => $p->assurance->code,
                'phone_paiement' => $p->phone,
                'agent' => $p->user->name ?? 'N/A'
            ];
        });

        return response()->json([
            'montant_recherche' => $montant,
            'nombre_resultats' => $results->count(),
            'paiements' => $results
        ]);
    }

    private function updateAllMontantRestant()
    {
        $assurances = Assurance::all();
        foreach ($assurances as $assurance) {
            $this->updateMontantRestant($assurance->id);
        }
    }

    private function updateMontantRestant($assuranceId)
    {
        $assurance = Assurance::find($assuranceId);
        if (!$assurance) return;

        $totalPaid = Paiement::where('assurance_id', $assuranceId)
            ->where('status', 'completed')
            ->sum('montant');

        $montantRestant = max(0, $assurance->montant - $totalPaid);
        $assurance->update(['montant_restant' => $montantRestant]);
    }
}