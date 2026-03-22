<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use App\Http\Resources\CampusResource;
use Illuminate\Http\Request;

class CampusController extends Controller
{
    public function index()
    {
        return CampusResource::collection(Campus::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'adresse'     => 'required|string',
            'type'        => 'required|string',
        ]);

        $campus = Campus::create($validated);
        return new CampusResource($campus);
    }

    public function show(string $id)
    {
        $campus = Campus::findOrFail($id);
        return new CampusResource($campus);
    }

    public function update(Request $request, string $id)
    {
        $campus = Campus::findOrFail($id);
        $campus->update($request->all());
        return new CampusResource($campus);
    }

    public function destroy(string $id)
    {
        $campus = Campus::findOrFail($id);
        $campus->delete();
        return response()->json(['message' => 'Campus supprimé'], 200);
    }
}