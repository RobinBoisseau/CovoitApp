<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use App\Http\Resources\EmployeResource;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index()
    {
        return EmployeResource::collection(Employe::with('voitures', 'campuses')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'    => 'required|string',
            'prenom' => 'required|string',
            'email'  => 'required|email|unique:employes',
        ]);

        $employe = Employe::create($validated);
        return new EmployeResource($employe);
    }

    public function show(string $id)
    {
        $employe = Employe::with('voitures', 'campuses')->findOrFail($id);
        return new EmployeResource($employe);
    }

    public function update(Request $request, string $id)
    {
        $employe = Employe::findOrFail($id);
        $employe->update($request->all());
        return new EmployeResource($employe->load('voitures', 'campuses'));
    }

    public function destroy(string $id)
    {
        $employe = Employe::findOrFail($id);
        $employe->delete();
        return response()->json(['message' => 'Employé supprimé'], 200);
    }
}