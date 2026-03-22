<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use App\Http\Resources\TrajetResource;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function index()
    {
        return TrajetResource::collection(
            Trajet::with('campusDepart', 'campusArrivee', 'conducteur', 'voiture')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_time_depart'  => 'required|date',
            'date_time_arrivee' => 'required|date',
            'id_campus_depart'  => 'required|exists:campus,id',
            'id_campus_arrivee' => 'required|exists:campus,id',
            'id_conducteur'     => 'required|exists:employes,id',
            'id_voiture'        => 'required|exists:voitures,id',
        ]);

        $trajet = Trajet::create($validated);
        return new TrajetResource($trajet->load('campusDepart', 'campusArrivee', 'conducteur', 'voiture'));
    }

    public function show(string $id)
    {
        $trajet = Trajet::with('campusDepart', 'campusArrivee', 'conducteur', 'voiture')->findOrFail($id);
        return new TrajetResource($trajet);
    }

    public function update(Request $request, string $id)
    {
        $trajet = Trajet::findOrFail($id);
        $trajet->update($request->all());
        return new TrajetResource($trajet->load('campusDepart', 'campusArrivee', 'conducteur', 'voiture'));
    }

    public function destroy(string $id)
    {
        $trajet = Trajet::findOrFail($id);
        $trajet->delete();
        return response()->json(['message' => 'Trajet supprimé'], 200);
    }
}