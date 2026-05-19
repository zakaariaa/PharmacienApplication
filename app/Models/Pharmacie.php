<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacie extends Model
{
    protected $table = 'pharmaciens';
    protected $fillable = [
        'nom_pharmacie', 'adresse', 'telephone', 'statut_pharmacie', 'user_id'
    ];
    
    public function pharmacien()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function medicaments()
    {
        return $this->hasManyThrough(Medicament::class, User::class, 'id', 'pharmacien_id');
    }
}