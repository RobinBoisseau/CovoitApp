<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use App\Http\Resources\VoitureResource;
use Illuminate\Http\Request;

class VoitureController extends Controller
{
    public function index()
    {
        return VoitureResource::collection(Voiture::with('proprietaire')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'modele'        => 'required|string',
            'nb_places'     => 'required|integer',
            'id_employe'    => 'required|exists:employes,id',
        ]);

        $voiture = Voiture::create($validated);
        return new VoitureResource($voiture->load('proprietaire'));
    }

    public function show(string $id)
    {
        $voiture = Voiture::with('proprietaire')->findOrFail($id);
        return new VoitureResource($voiture);
    }

    public function update(Request $request, string $id)
    {
        $voiture = Voiture::findOrFail($id);
        $voiture->update($request->all());
        return new VoitureResource($voiture->load('proprietaire'));
    }

    public function destroy(string $id)
    {
        $voiture = Voiture::findOrFail($id);
        $voiture->delete();
        return response()->json(['message' => 'Voiture supprimée'], 200);
    }
}