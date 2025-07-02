<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminManagementController extends Controller
{
    // Lister tous les admins
    public function index(Request $request)
    {
        if ($request->route()->getName() === 'locations.index') {
            return response()->json(Location::all());
        }
        $admins = User::where('role', 'admin')->with('location')->get();
        return response()->json($admins);
    }

    // Créer un nouvel admin et lier à une localité
    public function store(Request $request)
    {
        if ($request->route()->getName() === 'locations.store') {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $location = Location::create(['name' => $request->name]);
            return response()->json($location, 201);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'location_id' => 'required|exists:locations,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'location_id' => $request->location_id,
        ]);
        return response()->json($admin->load('location'), 201);
    }

    // Modifier un admin ou une localité
    public function update(Request $request, $id)
    {
        if ($request->route()->getName() === 'locations.update') {
            $location = Location::findOrFail($id);
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $location->update(['name' => $request->name]);
            return response()->json($location);
        }
        $admin = User::where('role', 'admin')->findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6',
            'location_id' => 'sometimes|required|exists:locations,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $admin->update($request->only(['name', 'email', 'location_id']));
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
            $admin->save();
        }
        return response()->json($admin->load('location'));
    }

    // Supprimer un admin ou une localité
    public function destroy(Request $request, $id)
    {
        if ($request->route()->getName() === 'locations.destroy') {
            $location = Location::findOrFail($id);
            $location->delete();
            return response()->json(['message' => 'Localité supprimée avec succès.']);
        }
        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->delete();
        return response()->json(['message' => 'Admin supprimé avec succès.']);
    }
}
