<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Trajet extends Model
{
    protected $fillable = ['date_time_depart', 'date_time_arrivee', 'voiture_id', 'campus_depart_id', 'campus_arrivee_id'];

    // Un trajet est effectué par une voiture (Relation Conduit)
    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class);
    }

    // Un trajet a un campus de départ
    public function campusDepart(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_depart_id');
    }

    // Un trajet a un campus d'arrivée
    public function campusArrivee(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_arrivee_id');
    }

    // Un trajet a plusieurs passagers (Relation estPassager)
    public function passagers(): BelongsToMany
    {
        return $this->belongsToMany(Employe::class, 'est_passager')
                    ->withPivot('date_inscription');
    }
}