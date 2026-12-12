<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneMedicament extends Model
{
    protected $fillable = [
        'quantite', 'prix_total', 'id_commande', 'id_medicament',
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'id_commande');
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'id_medicament');
    }
}
