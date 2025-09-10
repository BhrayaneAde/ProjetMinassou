<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Epargne;

class EpargneController extends Controller
{
    public function index(){
        $Epargne = Epargne::orderBy('id','desc')->get();
        $select = Epargne::orderBy('id','desc')->get();
        return response()->json([
            "Epargne"=>$Epargne,
            "select"=>$select
        ]);
    }

    public function createEpargne(Request $request){
        $this->validate($request,[
            'assurance_id'=>'required', 
            'montant'=>'required', 
            'date_paiement'=>'required', 
            'statuts'=>'required'
        ]);

        $Epargne = Epargne::create([
            'assurance_id'=>$request->assurance_id, 
            'montant'=>$request->montant, 
            'date_paiement'=>$request->date_paiement, 
            'statuts'=>$request->statuts
        ]);

        return response()->json([
            "Epargne"=>$Epargne
        ]);
    }

    public function showEpargne($id){
        $Epargne = Epargne::with('assurance')->find($id);
        if (!$Epargne) {
            return response()->json(['error' => 'Épargne non trouvée'], 404);
        }
        return response()->json([
            "Epargne"=>$Epargne
        ]);
    }

    public function updateEpargne(Request $request, $id){
        $data = Epargne::find($id);
        if (!$data) {
            return response()->json(['error' => 'Épargne non trouvée'], 404);
        }
        $data->update($request->all());
        return response()->json([
            "Epargne"=>$data->fresh()
        ]);
    }

    public function deleteEpargne($id){
        $data = Epargne::find($id);
        if (!$data) {
            return response()->json(['error' => 'Épargne non trouvée'], 404);
        }
        $data->delete();
        return response()->json([
            "message"=>"Épargne supprimée avec succès"
        ]);
    }
}
