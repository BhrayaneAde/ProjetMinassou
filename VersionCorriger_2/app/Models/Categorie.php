<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'montant'];

    public function tarifs()
    {
        return $this->hasMany(Tarif::class);
    }

    public function assurances()
    {
        return $this->hasMany(Assurance::class);
    }
}
