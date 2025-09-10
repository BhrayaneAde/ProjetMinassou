<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;

class ClientController extends Controller
{
    public function index(){
        $Client = Client::with(['user','assurances'])->orderBy('id','desc')->get();
        $select = Client::orderBy('id','desc')->get();
        return response()->json([
            "Client"=>$Client,
            "select"=>$select
        ]);
    }

    public function createClient(Request $request){
        $this->validate($request,[
            'nom'=>"required",
            'prenom'=>"required",
            'email'=>"required",
            'phone'=>"required",
            'genre'=>"required",
            'naissance'=>"required",
            'ville'=>"required",
            'quartier'=>"required",
            'npi'=>"required",
            'lieu'=>"required",
            'password'=>["required","string","min:8","max:30","confirmed"],
            'bgcolor'=>"required",
            'user_id'=>"required"
        ]);

        $Client = Client::create([
            'nom'=>$request->nom,
            'prenom'=>$request->prenom,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'genre'=>$request->genre,
            'naissance'=>$request->naissance,
            'ville'=>$request->ville,
            'quartier'=>$request->quartier,
            'npi'=>$request->npi,
            'lieu'=>$request->lieu,
            'password'=>Hash::make($request->password),
            'bgcolor'=>$request->bgcolor,
            'photo'=>$request->photo,
            'user_id'=>$request->user_id
        ]);

        return response()->json([
            "Client"=>$Client
        ]);
    }

    public function showClient($id){
        $Client = Client::with(['user','assurances'])->find($id);
        if (!$Client) {
            return response()->json(['error' => 'Client non trouvé'], 404);
        }
        return response()->json([
            "Client"=>$Client
        ]);
    }

    public function updateClient(Request $request, $id){
        $data = Client::find($id);
        if (!$data) {
            return response()->json(['error' => 'Client non trouvé'], 404);
        }
        $data->update($request->all());
        return response()->json([
            "Client"=>$data->fresh()
        ]);
    }

    public function deleteClient($id){
        $data = Client::find($id);
        if (!$data) {
            return response()->json(['error' => 'Client non trouvé'], 404);
        }
        // Vérifier s'il y a des assurances liées
        if ($data->assurances()->count() > 0) {
            return response()->json(['error' => 'Impossible de supprimer un client avec des assurances liées'], 409);
        }
        $data->delete();
        return response()->json([
            "message"=>"Client supprimé avec succès"
        ]);
    }

    public function login(Request $request){
        $request->validate([
            "phone"=>"required",
            "password"=>"required",
        ]);

        $client = Client::where('phone', $request->phone)->first();


        // Vérifie si le client existe et si le mot de passe correspond
        if (!$client || !Hash::check($request->password, $client->password)) {
            return response()->json([
                'message' => 'Identifiants incorrects'
            ], 401);
        }

        // Création du token avec Sanctum
        $token = $client->createToken('auth_token')->plainTextToken;



        return response()->json([
            'message'=>'Connexion réussie',
            'Client'=>$client,
            'token' => $token
        ]);
    }

    public function getClient(Request $request){
        // Avec Sanctum (tokens personnels), l'utilisateur authentifié est accessible via $request->user()
        $client = $request->user();

        return response()->json([
            "Client" => $client,
        ]);
    }

    public function logout(Request $request){
        $Client = Auth::user();
        if ($Client) {

            $request->user()->currentAccessToken()->delete();

            return response()->json([
                "message"=>"Deconnexion"
            ],200);
        }
    }
}
