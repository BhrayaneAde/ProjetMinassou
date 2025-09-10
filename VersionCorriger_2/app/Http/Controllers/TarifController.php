<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarif;

class TarifController extends Controller
{
    public function index(){
        $Tarif = Tarif::with(['categorie','user'])->orderBy('id','desc')->get();
        $select = Tarif::orderBy('id','desc')->get();
        return response()->json([
            "Tarif"=>$Tarif,
            "select"=>$select
        ]);
    }

    public function createTarif(Request $request){
        $this->validate($request,[
            'categorie_id'=>"required",
            'user_id'=>"required",
            'interval_puissance'=>"required",
            'duree'=>"required",
            'caburant'=>"required",
            'type'=>"required",
            'montant'=>"required"
        ]);

        $Tarif = Tarif::create([
            'categorie_id'=>$request->categorie_id,
            'user_id'=>$request->user_id,
            'interval_puissance'=>$request->interval_puissance,
            'duree'=>$request->duree,
            'caburant'=>$request->caburant,
            'type'=>$request->type,
            'place'=>$request->place,
            'poids'=>$request->poids,
            'montant'=>$request->montant
        ]);

        return response()->json([
            "Tarif"=>$Tarif
        ]);
    }

    public function showTarif($id){
        $Tarif = Tarif::with(['categorie','user'])->find($id);
        if (!$Tarif) {
            return response()->json(['error' => 'Tarif non trouvé'], 404);
        }
        return response()->json([
            "Tarif"=>$Tarif
        ]);
    }

    public function updateTarif(Request $request, $id){
        $data = Tarif::find($id);
        if (!$data) {
            return response()->json(['error' => 'Tarif non trouvé'], 404);
        }
        $data->update($request->all());
        return response()->json([
            "Tarif"=>$data->fresh()
        ]);
    }

    public function deleteTarif($id){
        $data = Tarif::find($id);
        if (!$data) {
            return response()->json(['error' => 'Tarif non trouvé'], 404);
        }
        $data->delete();
        return response()->json([
            "message"=>"Tarif supprimé avec succès"
        ]);
    }

    public function getMontantByAssurance(Request $request){

        $this->validate($request,[
            'categorie_id'=>"required|integer",
            'duree'=>"required|string",
            'caburant'=>"required|string",
            'type'=>"required|string",
            'puissance_moteur'=>'required|numeric|min:1'
        ]);

        // Log des paramètres reçus pour debug
        \Log::info('Calcul montant assurance', [
            'categorie_id' => $request->categorie_id,
            'duree' => $request->duree,
            'caburant' => $request->caburant,
            'type' => $request->type,
            'puissance_moteur' => $request->puissance_moteur,
            'place' => $request->place,
            'poids' => $request->poids
        ]);

        //Récupère tous les tarifs correspondant à la catégorie et au type de client
        $query = Tarif::where('categorie_id', $request->categorie_id)
                        ->where('duree',$request->duree)
                        ->where('caburant',$request->caburant)
                        ->where('type',$request->type);

        if (is_null($request->place)) {
            // Si l'utilisateur n'a PAS envoyé de place, chercher les tarifs où place est NULL
            $query->whereNull('place');
        } else {
            // Sinon chercher les tarifs correspondant à la place envoyée
            $query->where('place', $request->place);
        }

        // Filtre conditionnel sur poids
        if (is_null($request->poids)) {
            $query->whereNull('poids');
        } else {
            $query->where('poids', $request->poids);
        }

        $tarifs = $query->get();
        
        \Log::info('Tarifs trouvés', ['count' => $tarifs->count(), 'tarifs' => $tarifs->toArray()]);

        if ($tarifs->isEmpty()) {
            return response()->json([
                'montant' => 0,
                'message' => 'Aucun tarif trouvé pour ces critères'
            ]);
        }

        $puissance = (int) $request->puissance_moteur; // Convertir la puissance en nombre

        foreach ($tarifs as $tarif){
            // Extraire l'intervalle de puissance (ex: "3CV-6CV" → 3 et 6)
            if (preg_match('/(\d+)CV-(\d+)CV/', $tarif->interval_puissance, $matches)){

                $min = (int) $matches[1]; // Valeur min (ex: 3)
                $max = (int) $matches[2]; // Valeur max (ex: 6)

                // Vérifier si la puissance saisie appartient à l'intervalle
                if ($puissance >= $min && $puissance <= $max) {
                    \Log::info('Tarif trouvé', ['tarif_id' => $tarif->id, 'montant' => $tarif->montant]);
                    return response()->json(['montant' => $tarif->montant]);
                }

            }elseif (preg_match('/^(\d+)CV$/', $tarif->interval_puissance, $matches)) {
                $val = (int) $matches[1];

                if ($puissance === $val) {
                    \Log::info('Tarif trouvé (exact)', ['tarif_id' => $tarif->id, 'montant' => $tarif->montant]);
                    return response()->json(['montant' => $tarif->montant]);
                }
            } elseif (preg_match('/^(\d+)CV\+?$/', $tarif->interval_puissance, $matches)) {
                $val = (int) $matches[1];

                if ($puissance >= $val) {
                    \Log::info('Tarif trouvé (supérieur)', ['tarif_id' => $tarif->id, 'montant' => $tarif->montant]);
                    return response()->json(['montant' => $tarif->montant]);
                }
            }
        }
        
        \Log::warning('Aucun tarif ne correspond à la puissance', ['puissance' => $puissance]);
        return response()->json([
            'montant' => 0,
            'message' => 'Aucun tarif ne correspond à cette puissance'
        ]); // Si aucun tarif ne correspond
    }
}
