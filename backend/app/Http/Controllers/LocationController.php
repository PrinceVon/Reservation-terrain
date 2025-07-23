<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    // Liste des localités
    public function index()
    {
        return response()->json(Location::all());
    }

    // Créer une localité
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:locations,name',
        ]);
        $location = Location::create(['name' => $request->name]);
        return response()->json($location, 201);
    }

    // Modifier une localité
    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);
        $request->validate([
            'name' => 'required|string|unique:locations,name,' . $id,
        ]);
        $location->name = $request->name;
        $location->save();
        return response()->json($location);
    }

    // Supprimer une localité
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();
        return response()->json(['message' => 'Localité supprimée']);
    }
} 