<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'date_commande', 'statut', 'methode_paiement',
        'type_commande', 'id_client', 'id_pharmacien', 'id_ordonnance',
         'justification_refus'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }
    public function pharmacien()
    {
        return $this->belongsTo(Pharmacien::class, 'id_pharmacien');
    }
    public function ordonnance()
    {
        return $this->belongsTo(Ordonnance::class, 'id_ordonnance');
    }
    public function ligneMedicaments()
    {
        return $this->hasMany(LigneMedicament::class, 'id_commande');
    }

    public function livraison()
    {
        return $this->hasOne(Livraison::class, 'id_commande');
    }
    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'id_commande');
    }
    public function symptome()
    {
        return $this->hasOne(Symptome::class, 'id_client', 'id_client');
    }
}