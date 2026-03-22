<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'email'];

    public function voitures(): HasMany
    {
        return $this->hasMany(Voiture::class, 'employe_id');
    }

    /**
     * Correction de l'erreur SQL : On précise le nom de la table pivot 'frequente'
     */
    public function campuses(): BelongsToMany
{
    // On précise : Table pivot, Clé de l'employé, Clé du campus
    // VERIFIE BIEN DANS phpMyAdmin : si tes colonnes s'appellent 'id_employe', mets 'id_employe'
    return $this->belongsToMany(Campus::class, 'frequente', 'employe_id', 'campus_id');
}

    public function compterVoitures() {
        return $this->voitures()->count();
    }

    public function possedeModele($modele) {
        return $this->voitures()->where('modele', 'like', '%' . $modele . '%')->exists();
    }

    public function getStatut() {
        $nb = $this->compterVoitures();
        if ($nb === 0) return "Pas conducteur";
        if ($nb === 1) return "Conducteur";
        return "Conducteur très actif";
    }
}