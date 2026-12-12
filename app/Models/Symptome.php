<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Symptome extends Model
{
    protected $fillable = [
        'description', 'allergies', 'id_client', 'id_commande',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'id_commande');
    }
}
