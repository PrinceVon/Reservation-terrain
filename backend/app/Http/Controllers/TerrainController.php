<?php

namespace App\Http\Controllers;

use App\Models\Terrain;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TerrainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Terrain::with('images', 'location');

        if ($request->has('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%$search%");
        }
        $terrains = $query->get();
        return response()->json($terrains);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'description' => 'nullable|string',
            'day_price' => 'required|integer',
            'night_price' => 'required|integer',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'name.required' => 'Le nom du terrain est obligatoire.',
            'location_id.required' => 'La localité est obligatoire.',
            'location_id.exists' => 'La localité sélectionnée est invalide.',
            'day_price.required' => 'Le tarif jour est obligatoire.',
            'night_price.required' => 'Le tarif nuit est obligatoire.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format jpeg, png, jpg, gif ou webp.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $terrain = Terrain::create($request->only(['name', 'location_id', 'description', 'day_price', 'night_price']));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('terrains', 'public');
                Image::create([
                    'terrain_id' => $terrain->id,
                    'path' => $path,
                ]);
            }
        }

        return response()->json($terrain->load('images'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $terrain = Terrain::with('images', 'location')->findOrFail($id);
        return response()->json($terrain);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $terrain = Terrain::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'location_id' => 'sometimes|required|exists:locations,id',
            'description' => 'nullable|string',
            'day_price' => 'sometimes|required|integer',
            'night_price' => 'sometimes|required|integer',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $terrain->update($request->only(['name', 'location_id', 'description', 'day_price', 'night_price']));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('terrains', 'public');
                Image::create([
                    'terrain_id' => $terrain->id,
                    'path' => $path,
                ]);
            }
        }

        return response()->json($terrain->load('images'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $terrain = Terrain::findOrFail($id);
        // Supprimer les images du stockage
        foreach ($terrain->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
        $terrain->delete();
        return response()->json(['message' => 'Terrain supprimé avec succès.']);
    }
}
