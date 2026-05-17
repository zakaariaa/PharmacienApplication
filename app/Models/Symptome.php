<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Symptome extends Model
{
    protected $fillable = [
        'description', 'allergies', 'id_client', 'id_pharmacien'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function pharmacien()
    {
        return $this->belongsTo(Pharmacien::class, 'id_pharmacien');
    }
}