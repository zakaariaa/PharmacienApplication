<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = [
        'montant', 'methode', 'statue', 'date_paiement', 'id_commande',
    ];

    protected $casts = [
        'date_paiement' => 'date',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'id_commande');
    }
}
