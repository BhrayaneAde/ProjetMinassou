<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Authenticatable
{
    use HasFactory;
    use HasApiTokens, Notifiable;

    protected $fillable = ['nom','prenom','email','phone','genre','naissance','ville','quartier','npi','lieu','password','bgcolor','photo','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assurances()
    {
        return $this->hasMany(Assurance::class);
    }
}
