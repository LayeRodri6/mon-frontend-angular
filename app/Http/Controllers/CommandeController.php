<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Facture;
use App\Models\Produit;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;



class CommandeController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'produits' => 'required|array',
            'montant_total' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $user = User::find($request->user_id);

        foreach ($request->produits as $produitData) {
            $produit = Produit::find($produitData['product_id']);

            if (!$produit) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Produit non trouvé: ' . $produitData['nom']
                ], 404);
            }

            // Vérifier si le stock est suffisant
            if ($produit->stock < $produitData['quantity']) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Stock insuffisant pour ' . $produit->nom .
                        '. Stock disponible: ' . $produit->stock .
                        ', Quantité demandée: ' . $produitData['quantity']
                ], 400);
            }
        }

        $commande = new Commande();
        $commande->numCommande = $commande->generateNumCommande();
        $commande->nombreDeProduit = count($request->produits);
        $commande->username = $user->name;
        $commande->user_id = $request->user_id;
        $commande->montant_total = $request->montant_total;
        $commande->produits = json_encode($request->produits);
        $commande->save();

        foreach ($request->produits as $produitData) {
            $produit = Produit::find($produitData['product_id']);
            $produit->stock -= $produitData['quantity'];
            $produit->save();

            // Optionnel: Historique des stocks
            // Vous pourriez ajouter ici un système d'historique des stocks
        }
        // Générer le numéro de facture
        $factureModel = new Facture();
        $numeroFacture = $factureModel->generateNumFacture();

        // Générer la facture PDF
        $pdf = Pdf::loadView('facture', [
            'commande' => $commande,
            'numFacture' => $numeroFacture
        ]);

        //Sauvegarder la facture dans storage
        $pdfPath = 'factures/facture_' . $commande->numCommande . '.pdf';
        storage_path('app/public/' . $pdfPath);
        $pdf->save(storage_path('app/public/' . $pdfPath));

        $facture = Facture::create([
            'numeroFacture' => $numeroFacture,
            'numCommande' => $commande->numCommande,
            'commande_id' => $commande->id,
            'user_id' => $user->id,
            'username' => $user->name,
            'montant_total' => $commande->montant_total,
            'fichier_pdf' => $pdfPath
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Commande créée avec succès',
            'commande' => $commande,
            'facture' => $facture,
            'facture_url' => asset('storage/' . $pdfPath),
            'facture_download_url' => route('facture.download', ['facture' => $numeroFacture]),
        ], 201);
    }

    public function downloadFacture($factureNumber)
    {
        // Trouver la facture par son numéro
        $facture = Facture::where('numeroFacture', $factureNumber)->first();

        if (!$facture) {
            return response()->json([
                'status' => 'error',
                'message' => 'Facture non trouvée'
            ], 404);
        }

        $filePath = storage_path('app/public/' . $facture->fichier_pdf);

        if (!file_exists($filePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Fichier facture non trouvé'
            ], 404);
        }

        return response()->download($filePath, $facture->numeroFacture . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function getUserFactures($userId)
    {
        $factures = Facture::where('user_id', $userId)
            ->with('commande')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'factures' => $factures
        ]);
    }

    public function getFacture($factureNumber)
    {
        $facture = Facture::where('numeroFacture', $factureNumber)
            ->with('commande')
            ->first();

        if (!$facture) {
            return response()->json([
                'status' => 'error',
                'message' => 'Facture non trouvée'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'facture' => $facture
        ]);
    }

    public function getUserCommandes($userId)
    {
        $commandes = Commande::where('user_id', $userId)
            ->with('facture') // Inclure la facture associée
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'commandes' => $commandes
        ]);
    }

}
