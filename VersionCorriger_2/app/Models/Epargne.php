<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Epargne extends Model
{
    use HasFactory;

    protected $fillable = ['assurance_id', 'montant', 'date_paiement', 'statuts'];

    public function assurance()
    {
        return $this->belongsTo(Assurance::class);
    }
}
