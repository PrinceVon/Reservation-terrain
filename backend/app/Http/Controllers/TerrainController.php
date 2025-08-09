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
        // Invalider le cache si demandé (clé legacy non utilisée mais on respecte le param)
        if (request()->has('_t')) {
            cache()->forget('terrains_list_available');
            cache()->forget('terrains_list_all');
        }

        $user = auth()->user();
        $role = $user?->role;

        // Par défaut: clients/visiteurs ne voient que les disponibles. Admin/Superadmin voient tout.
        $defaultOnlyAvailable = ($role === 'admin' || $role === 'superadmin') ? '0' : '1';
        $onlyAvailable = filter_var(request('onlyAvailable', $defaultOnlyAvailable), FILTER_VALIDATE_BOOLEAN);

        // Filtre optionnel par localité (pour superadmin) et filtrage forcé (pour admin)
        $requestedLocationId = request('location_id');

        // Clé de cache tenant compte du rôle et de la localité
        $cacheKeyParts = [
            'terrains_list',
            $onlyAvailable ? 'available' : 'all',
        ];
        if ($role === 'admin' && $user?->location_id) {
            $cacheKeyParts[] = 'loc_'.$user->location_id;
        } elseif ($role === 'superadmin' && $requestedLocationId) {
            $cacheKeyParts[] = 'loc_'.$requestedLocationId;
        }
        $cacheKey = implode('_', $cacheKeyParts);
        $cacheDuration = 300; // 5 minutes

        $terrains = cache()->remember($cacheKey, $cacheDuration, function () use ($onlyAvailable, $role, $user, $requestedLocationId) {
            $query = \App\Models\Terrain::with(['images', 'location'])
                ->select('id', 'name', 'description', 'location_id', 'day_price', 'night_price', 'is_available');

            // Filtrage par disponibilité
            if ($onlyAvailable) {
                $query->where('is_available', true);
            }

            // Filtrage par rôle
            if ($role === 'admin' && $user?->location_id) {
                $query->where('location_id', $user->location_id);
            } elseif ($role === 'superadmin' && $requestedLocationId) {
                $query->where('location_id', $requestedLocationId);
            }

            return $query->get()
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
        $terrain = Terrain::create($request->only(['name', 'description', 'location_id', 'day_price', 'night_price', 'is_available']));
        // Ajout d'images
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('images', 'public');
                $terrain->images()->create(['path' => $path]);
            }
        }
        
        // Invalider le cache (global et par localité)
        cache()->forget('terrains_list_available');
        cache()->forget('terrains_list_all');
        if ($terrain->location_id) {
            cache()->forget('terrains_list_available_loc_' . $terrain->location_id);
            cache()->forget('terrains_list_all_loc_' . $terrain->location_id);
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
        $terrain->update($request->only(['name', 'description', 'location_id', 'day_price', 'night_price', 'is_available']));
        // Ajout d'images
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('images', 'public');
                $terrain->images()->create(['path' => $path]);
            }
        }
        
        // Invalider le cache (global et par localité)
        cache()->forget('terrains_list_available');
        cache()->forget('terrains_list_all');
        if ($terrain->location_id) {
            cache()->forget('terrains_list_available_loc_' . $terrain->location_id);
            cache()->forget('terrains_list_all_loc_' . $terrain->location_id);
        }
        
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
            
            // Invalider le cache (global et par localité)
            cache()->forget('terrains_list_available');
            cache()->forget('terrains_list_all');
            if ($terrain->location_id) {
                cache()->forget('terrains_list_available_loc_' . $terrain->location_id);
                cache()->forget('terrains_list_all_loc_' . $terrain->location_id);
            }
            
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

    /**
     * Basculer la disponibilité d'un terrain (admin/superadmin)
     */
    public function toggleAvailability(Request $request, $id)
    {
        $terrain = Terrain::findOrFail($id);
        $request->validate([
            'is_available' => 'required|boolean'
        ]);
        $terrain->is_available = (bool) $request->is_available;
        $terrain->save();
        cache()->forget('terrains_list_available');
        cache()->forget('terrains_list_all');
        if ($terrain->location_id) {
            cache()->forget('terrains_list_available_loc_' . $terrain->location_id);
            cache()->forget('terrains_list_all_loc_' . $terrain->location_id);
        }
        return response()->json(['message' => 'Disponibilité mise à jour.', 'terrain' => $terrain]);
    }
}
