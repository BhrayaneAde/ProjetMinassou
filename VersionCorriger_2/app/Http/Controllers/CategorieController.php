<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index(){
        $Categorie = Categorie::orderBy('id','desc')->get();
        $select = Categorie::orderBy('id','desc')->get();
        return response()->json([
            "Categorie"=>$Categorie,
            "select"=>$select
        ]);
    }

    public function createCategorie(Request $request){
        $this->validate($request,[
            'name'=>'required',
            'montant'=>'nullable|numeric|min:0'
        ]);

        $Categorie = Categorie::create([
            'name'=>$request->name,
            'montant'=>$request->montant ?? 0
        ]);

        return response()->json([
            "Categorie"=>$Categorie
        ]);
    }

    public function showCategorie($id){
        $Categorie = Categorie::with(['tarifs', 'assurances'])->find($id);
        if (!$Categorie) {
            return response()->json(['error' => 'Catégorie non trouvée'], 404);
        }
        return response()->json([
            "Categorie"=>$Categorie
        ]);
    }

    public function updateCategorie(Request $request, $id){
        $data = Categorie::find($id);
        if (!$data) {
            return response()->json(['error' => 'Catégorie non trouvée'], 404);
        }
        $data->update($request->all());
        return response()->json([
            "Categorie"=>$data->fresh()
        ]);
    }

    public function deleteCategorie($id){
        $data = Categorie::find($id);
        if (!$data) {
            return response()->json(['error' => 'Catégorie non trouvée'], 404);
        }
        // Vérifier s'il y a des tarifs ou assurances liés
        if ($data->tarifs()->count() > 0 || $data->assurances()->count() > 0) {
            return response()->json(['error' => 'Impossible de supprimer une catégorie avec des éléments liés'], 409);
        }
        $data->delete();
        return response()->json([
            "message"=>"Catégorie supprimée avec succès"
        ]);
    }
}
