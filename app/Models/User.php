<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'prenom', 'email', 'password', 'tel', 'role', 'adresse',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Ajoutez cette méthode
    public function pharmacie()
    {
        return $this->hasOne(Pharmacie::class, 'user_id');
    }

    public function pharmacien()
    {
        return $this->hasOne(Pharmacien::class);
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'id_client');
    }

    public function symptomes()
    {
        return $this->hasMany(Symptome::class, 'id_client');
    }

    public function livraisons()
    {
        return $this->hasMany(Livraison::class, 'id_livreur');
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isPharmacien()
    {
        return $this->role === 'pharmacien';
    }

    public function isLivreur()
    {
        return $this->role === 'livreur';
    }
}
