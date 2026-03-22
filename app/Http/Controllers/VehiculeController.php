<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use App\Models\Employe;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    // Affiche les détails (protégé par le middleware not.bus)
    public function show($id)
    {
        $voiture = Voiture::with('employe')->findOrFail($id);
        return view('voitures.show', compact('voiture'));
    }

    // Affiche le formulaire d'ajout (Appelé par le middleware has.car)
    public function create($id)
    {
        // On récupère l'employé pour l'afficher dans le titre
        $employe = Employe::findOrFail($id);
        return view('voitures.create', ['employe_id' => $id, 'employe' => $employe]);
    }

    // Enregistre la voiture dans la base
    public function store(Request $request)
    {
        $request->validate([
            'modele' => 'required',
            'nb_places' => 'required|integer',
            'employe_id' => 'required|exists:employes,id'
        ]);

        Voiture::create([
            'modele' => $request->modele,
            'nb_places' => $request->nb_places,
            'employe_id' => $request->employe_id
        ]);

        // Redirection vers le profil : has.car laissera passer cette fois !
        return redirect()->route('employes.show', $request->employe_id)
                         ->with('success', 'Voiture ajoutée avec succès !');
    }
}