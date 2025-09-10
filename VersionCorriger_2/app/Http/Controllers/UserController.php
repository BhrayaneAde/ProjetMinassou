<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\ResetPasswordCodeMail;

class UserController extends Controller
{
    public function index(){
        $user = User::orderBy('id','desc')->get();
        $select = User::orderBy('id','desc')->get();
        return response()->json([
            "user"=>$user,
            "select"=>$select
        ]);
    }

    public function createUser(Request $request){
        $this->validate($request,[
            'nom'=>'required',
            'prenom'=>'required',
            'genre'=>'required',
            'role'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'password'=>["required","string","min:8","max:30","confirmed"],
            'bgcolor'=>'required',
            'status'=>'required',
        ]);

        $user = User::create([
            'nom'=>$request->nom,
            'prenom'=>$request->prenom,
            'genre'=>$request->genre,
            'role'=>$request->role,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>Hash::make($request->password),
            'photo'=>$request->photo,
            'bgcolor'=>$request->bgcolor,
            'status'=>$request->status
        ]);

        return response()->json([
            "user"=>$user
        ]);
    }

    public function showUser($id){
        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json([
            "user"=>$user
        ]);
    }

    public function updateUser(Request $request, $id){
        $data = User::find($id);
        if (!$data) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }
        $data->update($request->all());
        return response()->json([
            "user"=>$data->fresh()
        ]);
    }

    public function deleteUser($id){
        $data = User::find($id);
        if (!$data) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }
        // Vérifier s'il y a des assurances ou tarifs liés
        if ($data->assurances()->count() > 0 || $data->tarifs()->count() > 0) {
            return response()->json(['error' => 'Impossible de supprimer un utilisateur avec des éléments liés'], 409);
        }
        $data->delete();
        return response()->json([
            "message"=>"Utilisateur supprimé avec succès"
        ]);
    }

    public function login(Request $request){
        $request->validate([
            "email"=>"required",
            "password"=>"required",
        ]);



        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
           return response()->json([
            "message"=>"Identifiants incorrects"
           ],401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;



        return response()->json([
            'message'=>'Connexion réussie',
            'user'=>$user,
            'token' => $token
        ]);
    }

    public function getUser(Request $request){
        try {
            $user = User::find(Auth::id());
            if (!$user) {
                return response()->json(['error' => 'Utilisateur non trouvé'], 404);
            }
            return response()->json([
                "user" => $user,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request){
        $user = Auth::user();
        if ($user) {

            $request->user()->currentAccessToken()->delete();

            return response()->json([
                "message"=>"Deconnexion"
            ],200);
        }
    }


    public function uploadImg(Request $request){ # Uploder une image dans un dossier

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif'
        ]);

        if ($request->hasFile('photo')) {

            // Génération d'un nom unique pour l'image
            $picName = time() . '.' . $request->file('photo')->extension();

            // Déplacement du fichier vers le répertoire public/images
            $request->file('photo')->move(public_path('images/Profils'), $picName);

            // Retourner l'URL de l'image téléchargée
            return response()->json(['image_url' => "/images/Profils/$picName"]);

        } else {
            // Aucun fichier image n'a été téléchargé, retourner une erreur
            return response()->json(['error' => "Aucune image n'a été téléchargée."], 400);
        }

    }

    public function deleteImage(Request $request, $hasFullPath = false){

        $request->validate([
            'photo'=>'required'
        ]);

        if (!$hasFullPath) {
            $filePath = public_path() .$request->photo;
        }

        if(file_exists($filePath)){
            @unlink($filePath);
        }

        return 'done';

    }

    public function changePassword(Request $request,$id){
        $request->validate([
            "current_password"=>"required",
            "new_password"=>"required|confirmed"
        ]);

         // Récupérer l'utilisateur par son ID
        $user = User::find($id);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'error'=>'Le mot de passe actuel est incorrect.'
            ],403);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Retourner une réponse de succès
        return response()->json([
            'message' => 'Le mot de passe a été changé avec succès.'
        ]);

    }

    public function sendResetCode(Request $request){
        $request->validate([
            'email'=>"required|email"
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message'=>'Adresse email introuvable.'
            ],404);
        }

        $code = rand(100000,999999);

        $user->reset_code = $code;
        $user->save();

        Mail::to($user->email)->send(new ResetPasswordCodeMail($code));

        return response()->json([
            'user'=>$user
        ]);
    }

    public function verifyResetCode(Request $request){
        $request->validate([
            'email' => 'required|email',
            'reset_code' => 'required'
        ]);

        $user = User::where('email', $request->email)->where('reset_code', $request->reset_code)->first();

        if (!$user) {
            return response()->json(['message' => 'Code invalide.'], 400);
        }else{
            $user->reset_code = null;
            $user->save();

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                "message"=>"Code vérifié avec succès et connexion effectuée",
                "user"=>$user,
                "token"=>$token
            ]);
        }
    }

    public function resetPassword(Request $request,$id){
        $request->validate([
            'password' => 'required|confirmed',
        ]);

        // Récupérer l'utilisateur par son ID
        $user = User::find($id);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Retourner une réponse de succès
        return response()->json([
            'message' => 'Le mot de passe a été changé avec succès.'
        ]);

    }

}
