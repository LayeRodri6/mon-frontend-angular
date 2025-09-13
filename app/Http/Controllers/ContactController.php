<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|min:10|max:1000',
            'email' => 'required|email', // Devient obligatoire pour les non-connectés
            'nom' => 'required|string|max:255', // Devient obligatoire pour les non-connectés
            'client_id' => 'nullable|exists:client,id', // Optionnel
            'user_id' => 'nullable|exists:users,id' // Optionnel
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        try {
            // Récupérer l'utilisateur authentifié si disponible
            $user = Auth::user();

            $contactData = [
                'message' => $request->message,
                'email' => $request->email,
                'nom' => $request->nom
            ];

            // Si l'utilisateur est connecté et a un client associé
            if ($user && $user->client) {
                $contactData['client_id'] = $user->client->id;
                $contactData['user_id'] = $user->id;
            }
            // Si les IDs sont fournis manuellement (pour les utilisateurs connectés via Angular)
            else if ($request->has('client_id') && $request->has('user_id')) {
                $contactData['client_id'] = $request->client_id;
                $contactData['user_id'] = $request->user_id;
            }
            // Sinon, laisser null (message de visiteur non connecté)
            else {
                $contactData['client_id'] = null;
                $contactData['user_id'] = null;
            }

            $contactMessage = ContactMessage::create($contactData);

            return response()->json([
                'status' => 'success',
                'message' => 'Message envoyé avec succès',
                'data' => $contactMessage
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de l\'envoi du message: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Récupérer les messages d'un client
     */
    public function getClientMessages($clientId)
    {
        // Récupérer l'utilisateur authentifié
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Non authentifié'
            ], 401);
        }

        // Vérifier que l'utilisateur demande ses propres messages
        if (!$user->client || $user->client->id != $clientId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Non autorisé à accéder à ces messages'
            ], 403);
        }

        $client = Client::find($clientId);

        if (!$client) {
            return response()->json([
                'status' => 'error',
                'message' => 'Client non trouvé'
            ], 404);
        }

        $messages = ContactMessage::where('client_id', $clientId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'messages' => $messages
        ]);
    }

}
