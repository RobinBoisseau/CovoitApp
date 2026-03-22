<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // Affiche la liste de tous les employés (Vue 1)
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }

    // Affiche le profil d'un employé (Vue 2)
    public function show(Request $request, $id)
    {
        $employe = Employe::with('voitures')->findOrFail($id);
        
        // Logique TD3 : Vérification du modèle de voiture
        $search = $request->query('modele_search');
        $hasModel = null;
        
        if (!empty($search)) {
            $hasModel = $employe->possedeModele($search);
        }

        return view('employes.show', compact('employe', 'hasModel', 'search'));
    }
}