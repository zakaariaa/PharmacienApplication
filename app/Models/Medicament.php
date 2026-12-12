<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    protected $fillable = [
        'nom', 'description', 'prix_unitaire',
        'quantite_stock', 'necessite_ordonnance', 'pharmacien_id',
    ];

    protected $casts = [
        'necessite_ordonnance' => 'boolean',
    ];

    public function pharmacien()
    {
        return $this->belongsTo(Pharmacien::class, 'pharmacien_id');
    }

    public function ligneMedicaments()
    {
        return $this->hasMany(LigneMedicament::class, 'id_medicament');
    }
}
