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
        // Invalider le cache si demandé
        if (request()->has('_t')) {
            cache()->forget('terrains_list');
        }
        
        // Optimisation avec cache et eager loading
        $cacheKey = 'terrains_list';
        $cacheDuration = 300; // 5 minutes
        
        $terrains = cache()->remember($cacheKey, $cacheDuration, function () {
            return \App\Models\Terrain::with(['images', 'location'])
                ->select('id', 'name', 'description', 'location_id', 'day_price', 'night_price')
                ->get()
                ->map(function ($terrain) {
                    $terrain->images_urls = $terrain->images->map(function($img) {
                        return url('storage/' . ltrim($img->path, '/'));
                    });
                    return $terrain;
                });
        });
        
        return response()->json($terrains);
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
        
        // Invalider le cache
        cache()->forget('terrains_list');
        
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
        
        // Invalider le cache
        cache()->forget('terrains_list');
        
        return $terrain->load('images', 'location');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Validation de l'ID
        if (!$id || $id === 'undefined' || !is_numeric($id)) {
            return response()->json([
                'error' => 'ID de terrain invalide.'
            ], 400);
        }

        try {
            $terrain = Terrain::findOrFail($id);
            
            // Vérifier s'il y a des réservations actives
            $activeReservations = $terrain->reservations()
                ->whereIn('status', ['en attente', 'approuvée', 'payée'])
                ->count();
            
            if ($activeReservations > 0) {
                return response()->json([
                    'error' => 'Impossible de supprimer ce terrain car il a des réservations actives.'
                ], 422);
            }
            
            // Supprimer les images du stockage
            foreach ($terrain->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
            
            $terrain->delete();
            
            // Invalider le cache
            cache()->forget('terrains_list');
            
            return response()->json(['message' => 'Terrain supprimé avec succès.']);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Terrain non trouvé.'
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Erreur suppression terrain: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la suppression du terrain.'
            ], 500);
        }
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

    /**
     * Supprimer une image par URL
     */
    public function destroyImageByUrl(Request $request, $terrainId)
    {
        $terrain = Terrain::findOrFail($terrainId);
        $imageUrl = $request->input('url');
        
        if (!$imageUrl) {
            return response()->json(['error' => 'URL de l\'image requise.'], 400);
        }
        
        // Extraire le chemin du fichier de l'URL
        $path = str_replace(url('storage/'), '', $imageUrl);
        $path = ltrim($path, '/');
        
        // Trouver l'image correspondante
        $image = $terrain->images()->where('path', $path)->first();
        
        if (!$image) {
            return response()->json(['error' => 'Image non trouvée.'], 404);
        }
        
        // Supprimer le fichier du stockage
        \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
        $image->delete();
        
        return response()->json(['message' => 'Image supprimée avec succès.']);
    }
}
