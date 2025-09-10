<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commission;

class CommissionController extends Controller
{
    public function index(){
        $Commission = Commission::orderBy('id','desc')->get();
        $select = Commission::orderBy('id','desc')->get();
        return response()->json([
            "Commission"=>$Commission,
            "select"=>$select
        ]);
    }

    public function createCommission(Request $request){
        $this->validate($request,[
            'assurance_id'=>'required',
            'montant'=>'required',
            'datecreation'=>'required',
        ]);

        $Commission = Commission::create([
            'assurance_id'=>$request->assurance_id,
            'montant'=>$request->montant,
            'datecreation'=>$request->datecreation,
        ]);

        return response()->json([
            "Commission"=>$Commission
        ]);
    }

    public function showCommission($id){
        $Commission = Commission::find($id);
        return response()->json([
            "Commission"=>$Commission
        ]);
    }

    public function updateCommission(Request $request, $id){
        $data = Commission::find($id);
        $Commission = $data->update($request->all());
        return response()->json([
            "Commission"=>$Commission
        ]);
    }

    public function deleteCommission($id){
        $data = Commission::find($id);
        $Commission = $data->delete();
        return response()->json([
            "Commission"=>$Commission
        ]);
    }
}
