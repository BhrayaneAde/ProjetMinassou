<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assurance;
use App\Models\Epargne;
use App\Models\Paiement;
use Carbon\Carbon;

class AssuranceController extends Controller
{
    public function index(){
        // Récupérer toutes les assurances avec leurs relations et paiements confirmés
        $Assurance = Assurance::with(['client','categorie','user','epargnes', 'paiements' => function($query) {
            $query->where('status', 'completed');
        }])->orderBy('id','desc')->get();
        
        // Calculer montant_restant pour chaque assurance sans requêtes supplémentaires
        $updateData = [];
        foreach ($Assurance as $assurance) {
            $totalPaid = $assurance->paiements->sum('montant');
            $montantRestant = max(0, $assurance->montant - $totalPaid);
<<<<<<< HEAD
            $assurance->setAttribute('montant_restant', $montantRestant);
=======
            $assurance->montant_restant = $montantRestant;
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
            $updateData[] = ['id' => $assurance->id, 'montant_restant' => $montantRestant];
        }
        
        // Mise à jour en lot pour optimiser les performances
        if (!empty($updateData)) {
            foreach ($updateData as $data) {
                Assurance::where('id', $data['id'])->update(['montant_restant' => $data['montant_restant']]);
            }
        }
        $select = Assurance::orderBy('id','desc')->get();
        
        return response()->json([
            "Assurance"=>$Assurance,
            "select"=>$select
        ]);
    }

    public function createAssurance(Request $request){
        $this->validate($request,[
            "code"=>"required",
            "client_id"=>"required",
            "categorie_id"=>"required",
            "type"=>"required",
            "caburant"=>"required",
            "puissance"=>"required",
            "duree"=>"required",
            "immatricule"=>"required",
            "anneeFiscale"=>"required",
            "echeance"=>"required",
            "method_epargne"=>"required",
            "montant"=>"required",
            "status"=>"required",
            "user_id"=>"required"
        ]);

        $assuranceExist = Assurance::where('immatricule',$request->immatricule)->where('status','enCours')->first();

        if ($assuranceExist) {
            return response()->json([
                'message'=>'Une assurance pour cette immatriculation est déjà en cours'
            ],403);
        }

        // Validation du montant
        $montant = floatval($request->montant);
        if ($montant <= 0) {
            return response()->json([
                'message'=>'Le montant doit être supérieur à 0'
            ], 422);
        }

        $Assurance = Assurance::create([
            "code"=>$request->code,
            "client_id"=>$request->client_id,
            "categorie_id"=>$request->categorie_id,
            "type"=>$request->type,
            "caburant"=>$request->caburant,
            "puissance"=>$request->puissance,
            "duree"=>$request->duree,
            "immatricule"=>$request->immatricule,
            "anneeFiscale"=>$request->anneeFiscale,
            "echeance"=>$request->echeance,
            "method_epargne"=>$request->method_epargne,
            "montant"=>$montant,
            "montant_restant"=>$montant, // Initialement, tout le montant reste à payer
            "place"=>$request->place,
            'poids'=>$request->poids,
            "status"=>$request->status,
            "user_id"=>$request->user_id
        ]);

        return response()->json([
            "Assurance"=>$Assurance
        ]);
    }

    public function showAssurance($id){
        $Assurance = Assurance::with(['client','categorie','user','epargnes'])->find($id);
        if (!$Assurance) {
            return response()->json(['error' => 'Assurance non trouvée'], 404);
        }
        return response()->json([
            "Assurance"=>$Assurance
        ]);
    }

    public function updateAssurance(Request $request, $id){
        $assurance = Assurance::with('paiements')->find($id);
        if (!$assurance) {
            return response()->json(['error' => 'Assurance non trouvée'], 404);
        }

        // Ne pas autoriser la mise à jour aveugle de tous les champs
        // Validation du montant si fourni
        if ($request->has('montant')) {
            $montant = floatval($request->montant);
            if ($montant <= 0) {
                return response()->json([
                    'message'=>'Le montant doit être supérieur à 0'
                ], 422);
            }
        }

        $allowed = [
            'code','client_id','categorie_id','type','caburant','puissance','duree',
            'immatricule','anneeFiscale','echeance','method_epargne','montant','place','poids','user_id'
        ];
        $payload = $request->only($allowed);

        // Mettre à jour les champs autorisés
        if (!empty($payload)) {
            $assurance->update($payload);
        }

        // Gestion sécurisée du statut: ne passer à "solder" que si paiements confirmés suffisent
        if ($request->has('status')) {
            $requestedStatus = $request->input('status');
            if ($requestedStatus === 'solder') {
                // Somme des paiements confirmés (completed) pour cette assurance
                $totalPaid = Paiement::where('assurance_id', $assurance->id)
                    ->where('status', 'completed')
                    ->sum('montant');

                $assuranceAmount = (float) $assurance->montant;
                $paidAmount = (float) $totalPaid;

                if ($paidAmount >= $assuranceAmount && $assuranceAmount > 0) {
                    $assurance->update(['status' => 'solder']);
                } else {
                    // Forcer le statut à rester en cours si condition non remplie
                    $assurance->update(['status' => 'enCours']);
                }
            } elseif (in_array($requestedStatus, ['enCours', 'valider', 'bloquer'])) {
                // Autoriser les autres statuts valides
                $assurance->update(['status' => $requestedStatus]);
            }
        }

        return response()->json([
            "Assurance"=>$assurance->fresh()
        ]);
    }

    public function deleteAssurance($id){
        $data = Assurance::find($id);
        if (!$data) {
            return response()->json(['error' => 'Assurance non trouvée'], 404);
        }
        // Vérifier s'il y a des épargnes ou paiements liés
        if ($data->epargnes()->count() > 0 || $data->paiements()->count() > 0) {
            return response()->json(['error' => 'Impossible de supprimer une assurance avec des éléments liés'], 409);
        }
        $data->delete();
        return response()->json([
            "message"=>"Assurance supprimée avec succès"
        ]);
    }

    public function getAssuranceClient($client_id){
        // Validation sécurisée de l'ID client
        if (!is_numeric($client_id) || $client_id <= 0) {
            return response()->json(['error' => 'ID client invalide'], 400);
        }
        
        $Assurance = Assurance::with(['client','categorie','user','epargnes', 'paiements' => function($query) {
            $query->where('status', 'completed');
        }])->where('client_id', (int)$client_id)->get();
        
        // Calculer montant_restant sans requêtes supplémentaires
        foreach ($Assurance as $assurance) {
            $totalPaid = $assurance->paiements->sum('montant');
<<<<<<< HEAD
            $assurance->setAttribute('montant_restant', max(0, $assurance->montant - $totalPaid));
=======
            $assurance->montant_restant = max(0, $assurance->montant - $totalPaid);
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
        }
        
        return response()->json([
            "Assurance"=>$Assurance
        ]);
    }

    /**
     * Met à jour le montant_restant d'une assurance
     */
    private function updateMontantRestant($assuranceId)
    {
        $assurance = Assurance::find($assuranceId);
        if (!$assurance) return;

        // Calculer le total des paiements confirmés
        $totalPaid = Paiement::where('assurance_id', $assuranceId)
            ->where('status', 'completed')
            ->sum('montant');

        $montantRestant = max(0, $assurance->montant - $totalPaid);
        
        // Mettre à jour le montant_restant
        $assurance->update(['montant_restant' => $montantRestant]);
        
        return $montantRestant;
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> d6ea7004da59501b504e751dc1df0283b3e20b9f
