<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProduitRequest;
use App\Services\ProduitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    protected $produitService;

    public function __construct(ProduitService $produitService)
    {
        $this->produitService = $produitService;
    }

    public function index()
    {
        $produits = $this->produitService->index();
        return response()->json($produits);
    }

    public function store(ProduitRequest $request): JsonResponse
    {
        try {
            // Les données sont automatiquement validées par ProduitRequest
            $validatedData = $request->validated();

            // Gestion de l'upload d'image
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->storeAs('public/produits', $imageName);
                $validatedData['image'] = $imageName;
            }

            $produit = $this->produitService->store($validatedData);

            return response()->json([
                'message' => 'Produit créé avec succès',
                'data' => $produit
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $produit = $this->produitService->show($id);
            return response()->json($produit);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Produit non trouvé',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(ProduitRequest $request, string $id): JsonResponse
    {
        try {
            $validatedData = $request->validated();

            // Gestion de l'upload de la nouvelle image
            if ($request->hasFile('image')) {
                $validatedData['image'] = $this->produitService->uploadImage($request->file('image'));
            }

            $produit = $this->produitService->update($validatedData, $id);

            return response()->json([
                'message' => 'Produit mis à jour avec succès',
                'data' => $produit->load('categorie')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->produitService->destroy($id);
            return response()->json(['message' => 'Produit supprimé avec succès']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la suppression',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function ajusterStock(string $id, int $quantite): JsonResponse
    {
        try {
            $produit = $this->produitService->ajusterStock($id, $quantite);
            return response()->json([
                'message' => 'Stock ajusté avec succès',
                'data' => $produit
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'ajustement du stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function startPromo(Request $request, string $id): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'pourcentage_promo' => 'required|numeric|min:1|max:100',
                'date_fin_promo' => 'required|date|after:today'
            ]);

            $produit = $this->produitService->startPromo($id, $validatedData);

            return response()->json([
                'message' => 'Promotion démarrée avec succès',
                'data' => $produit
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Données invalides',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Produit non trouvé'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors du démarrage de la promotion',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Terminer une promotion pour un produit
     */
    public function endPromo(string $id): JsonResponse
    {
        try {
            $produit = $this->produitService->endPromo($id);

            return response()->json([
                'message' => 'Promotion terminée avec succès',
                'data' => $produit
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Produit non trouvé'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de l\'arrêt de la promotion',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
