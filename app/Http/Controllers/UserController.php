<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // INDEX - Liste tous les utilisateurs
    public function index(): JsonResponse
    {
        $users = User::all();
        return response()->json($users);
    }

    // STORE - Crée un nouvel utilisateur
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:client,employe,admin'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role']
        ]);

        return response()->json($user, 201);
    }

    // SHOW - Affiche un utilisateur spécifique
    public function show(string $id): JsonResponse
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    // UPDATE - Met à jour un utilisateur
    public function update(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'role' => 'sometimes|in:client,employe,admin'
        ]);

        $user->update($validated);

        return response()->json($user);
    }

    // DESTROY - Supprime un utilisateur
    public function destroy(string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Empêche seulement la suppression de soi-même
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Vous ne pouvez pas supprimer votre propre compte'
            ], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }

    // CHANGE ROLE - Méthode supplémentaire pour changer le rôle
    public function changeRole(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role' => 'required|in:client,employe,admin'
        ]);

        $user->update(['role' => $validated['role']]);

        return response()->json($user);
    }
}
