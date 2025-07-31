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
    public function index()
    {
        $terrains = \App\Models\Terrain::with(['images', 'location'])->get();
        // Ajoute un champ images_urls pour chaque terrain
        foreach ($terrains as $terrain) {
            $terrain->images_urls = $terrain->images->map(function($img) {
                return url('storage/' . ltrim($img->path, '/'));
            });
        }
        return $terrains;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $terrain = Terrain::create($request->only(['name', 'description', 'location_id', 'day_price', 'night_price']));
        // Ajout d'images
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('images', 'public');
                $terrain->images()->create(['path' => $path]);
            }
        }
        return $terrain->load('images', 'location');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $terrain = Terrain::with('images', 'location')->findOrFail($id);
        
        // Générer les URLs des images
        $terrain->images_urls = $terrain->images->map(function($img) {
            return url('storage/' . ltrim($img->path, '/'));
        });
        
        return response()->json($terrain);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $terrain = Terrain::findOrFail($id);
        $terrain->update($request->only(['name', 'description', 'location_id', 'day_price', 'night_price']));
        // Ajout d'images
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('images', 'public');
                $terrain->images()->create(['path' => $path]);
            }
        }
        return $terrain->load('images', 'location');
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

    /**
     * Supprimer une image individuelle d'un terrain
     */
    public function destroyImage($id)
    {
        $image = \App\Models\Image::findOrFail($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
        $image->delete();
        return response()->json(['message' => 'Image supprimée avec succès.']);
    }
}
