<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthClientController extends Controller
{
    public function register(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            // Création de l'utilisateur
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'client', // Rôle toujours défini comme 'client'
            ]);

            // Génération du username client
            $username = $this->generateClientUsername($validated['name']);

            // Création du client dans la table client
            Client::create([
                'user_id' => $user->id,
                'username' => $username,
                'password' => Hash::make($validated['password']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Création du token d'authentification
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Client créé avec succès',
                'user' => $user,
                'client_username' => $username,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function login(Request $request)
    {
        // Validation des données de connexion
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Recherche du client par username
        $client = Client::where('username', $request->username)->first();

        // Vérification si le client existe et si le mot de passe correspond
        if (!$client || !Hash::check($request->password, $client->password)) {
            throw ValidationException::withMessages([
                'username' => ['Les identifiants sont incorrects.'],
            ]);
        }

        // Récupération de l'utilisateur associé
        $user = User::find($client->user_id);

        // Vérification que l'utilisateur a le rôle client
        if (!$user || $user->role !== 'client') {
            throw ValidationException::withMessages([
                'username' => ['Vous n\'êtes pas autorisé à vous connecter.'],
            ]);
        }

        // Suppression des anciens tokens
        $user->tokens()->delete();

        // Création d'un nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'client_username' => $client->username,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }


    /**
     * Déconnexion du client
     */
    public function logout(Request $request)
    {
        // Suppression du token courant
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }

    private function generateClientUsername($name)
    {
        // Récupérer le jour du mois (2 chiffres)
        $day = now()->format('d');

        // Récupérer le mois (2 chiffres)
        $month = now()->format('m');

        // Prendre les 2 premières lettres du nom (en majuscules)
        // Si le nom a moins de 2 lettres, compléter avec 'X'
        $nameInitials = strtoupper(substr($name, 0, 2));
        if (strlen($nameInitials) < 2) {
            $nameInitials .= str_repeat('X', 2 - strlen($nameInitials));
        }

        // Générer le username
        return "GB-CLT{$day}{$month}{$nameInitials}";
    }


}
