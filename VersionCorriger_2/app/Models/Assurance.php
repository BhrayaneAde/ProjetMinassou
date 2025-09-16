<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assurance extends Model
{
    use HasFactory;

    protected $fillable = ["code","client_id","categorie_id","type","caburant","puissance","duree","immatricule","anneeFiscale","echeance","method_epargne","montant","montant_restant","place","poids",'status','user_id'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function epargnes()
    {
        return $this->hasMany(Epargne::class);
    }

    // Relation avec Paiement (Un client peut avoir plusieurs paiements)
    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    // Une assurance peut avoir plusieurs commissions
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
