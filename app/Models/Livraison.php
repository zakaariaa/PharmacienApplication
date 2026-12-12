<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    protected $fillable = [
        'adresse_livraison', 'statut', 'justification',
        'id_commande', 'id_livreur',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'id_commande');
    }

    public function livreur()
    {
        return $this->belongsTo(User::class, 'id_livreur');
    }
}
