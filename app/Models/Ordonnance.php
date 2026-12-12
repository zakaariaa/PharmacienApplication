<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    protected $fillable = [
        'fichier', 'date_telechargement', 'statut',
    ];

    protected $casts = [
        'date_telechargement' => 'date',
    ];

    public function commande()
    {
        return $this->hasOne(Commande::class, 'id_ordonnance');
    }
}
