<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacien extends Model
{
    protected $fillable = [
        'nom_pharmacie', 'statut_pharmacie',
        'liste_sans_ordonnance', 'liste_avec_ordonnance', 'user_id',
    ];

    protected $casts = [
        'liste_sans_ordonnance' => 'array',
        'liste_avec_ordonnance' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicaments()
    {
        return $this->hasMany(Medicament::class, 'pharmacien_id');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'id_pharmacien');
    }

    public function symptomes()
    {
        return $this->hasMany(Symptome::class, 'id_pharmacien');
    }
}
