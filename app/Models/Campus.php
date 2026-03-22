<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campus extends Model
{
    // Laravel attend "campuses" ou "campuses" au pluriel par défaut. 
    // Si la table s'appelle "campuses", c'est bon.
    protected $table = 'campuses'; 

    protected $fillable = ['description', 'adresse', 'type'];

    // Un campus est fréquenté par plusieurs employés (Relation inverse Frequente)
    public function employes(): BelongsToMany
    {
        return $this->belongsToMany(Employe::class, 'frequente');
    }

    // Un campus peut être le point de départ de plusieurs trajets
    public function trajetsDepart(): HasMany
    {
        return $this->hasMany(Trajet::class, 'campus_depart_id');
    }

    // Un campus peut être le point d'arrivée de plusieurs trajets
    public function trajetsArrivee(): HasMany
    {
        return $this->hasMany(Trajet::class, 'campus_arrivee_id');
    }
}