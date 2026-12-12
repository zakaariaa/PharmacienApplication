<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    const STATUT_EN_ATTENTE = 'en_attente';

    const STATUT_EN_COURS = 'en_cours';

    const STATUT_VALIDEE = 'validee';

    const STATUT_EN_LIVRAISON = 'en_livraison';

    const STATUT_LIVREE = 'livree';

    const STATUT_REFUSEE = 'refusee';

    const STATUTS = [
        self::STATUT_EN_ATTENTE,
        self::STATUT_EN_COURS,
        self::STATUT_VALIDEE,
        self::STATUT_EN_LIVRAISON,
        self::STATUT_LIVREE,
        self::STATUT_REFUSEE,
    ];

    protected $fillable = [
        'date_commande', 'statut', 'methode_paiement',
        'type_commande', 'id_client', 'id_pharmacien', 'id_ordonnance',
        'justification_refus',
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
        return $this->hasOne(Symptome::class, 'id_commande', 'id');
    }

    public function isEnAttente()
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }

    public function isEnCours()
    {
        return $this->statut === self::STATUT_EN_COURS;
    }

    public function isValidee()
    {
        return $this->statut === self::STATUT_VALIDEE;
    }

    public function isEnLivraison()
    {
        return $this->statut === self::STATUT_EN_LIVRAISON;
    }

    public function isLivree()
    {
        return $this->statut === self::STATUT_LIVREE;
    }

    public function isRefusee()
    {
        return $this->statut === self::STATUT_REFUSEE;
    }
}
