<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assurance_id',
        'montant',
        'datecreation',
    ];

     // Une commission appartient à une assurance
     public function assurance()
     {
         return $this->belongsTo(Assurance::class);
     }
}
