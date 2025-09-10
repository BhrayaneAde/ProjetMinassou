<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'assurance_id',
        'epargne_id',
        'method_paiement',
        'select_phone',
        'phone',
        'montant',
        'user_id',
        'fedapay_transaction_id',
        'status'
    ];

    // Relation avec le modèle Client (Un paiement appartient à un client)
    public function assurance()
    {
        return $this->belongsTo(Assurance::class);
    }

    // Relation avec le modèle User (Un paiement est enregistré par un utilisateur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
