<?php

namespace App\services;

use App\Models\Produit;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProduitService
{
    public function index()
    {
        return Produit::with('categorie')->get();
    }

    public function store(array $data)
    {
        try {
            // Le service reçoit déjà les données validées
            // L'upload d'image est géré dans le Controller
            return Produit::create($data);
        } catch (\Exception $e) {
            Log::error('Erreur création produit: ' . $e->getMessage());
            throw $e;
        }
    }

    public function show(string $id)
    {
        return Produit::with('categorie')->findOrFail($id);
    }

    public function update(array $data, string $id)
    {
        try {
            $produit = Produit::findOrFail($id);
            $produit->update($data);
            return $produit;
        } catch (\Exception $e) {
            Log::error('Erreur modification produit: ' . $e->getMessage());
            throw $e;
        }
    }

    public function destroy(string $id)
    {
        try {
            $produit = Produit::findOrFail($id);

            if ($produit->image) {
                Storage::delete('public/produits/' . $produit->image);
            }

            $produit->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Erreur suppression produit: ' . $e->getMessage());
            throw $e;
        }
    }

    // Méthode utilitaire pour l'upload (utilisée par le Controller)
    public function uploadImage($imageFile)
    {
        try {
            $fileName = time() . '_' . $imageFile->getClientOriginalName();
            $imageFile->storeAs('public/produits', $fileName);
            return $fileName;
        } catch (\Exception $e) {
            Log::error('Erreur upload image: ' . $e->getMessage());
            throw $e;
        }
    }

    public function ajusterStock(string $id, int $quantite)
    {
        try {
            $produit = Produit::findOrFail($id);
            $produit->stock += $quantite;

            if ($produit->stock < 0) {
                throw new \Exception('Le stock ne peut pas être négatif');
            }

            $produit->save();
            return $produit;
        } catch (\Exception $e) {
            Log::error('Erreur ajustement stock: ' . $e->getMessage());
            throw $e;
        }
    }

    public function startPromo($id, array $data)
    {
        $produit = Produit::findOrFail($id);

        $produit->update([
            'en_promo' => true,
            'pourcentage_promo' => $data['pourcentage_promo'],
            'date_debut_promo' => now(),
            'date_fin_promo' => $data['date_fin_promo']
        ]);

        return $produit->fresh();
    }

    public function endPromo($id)
    {
        $produit = Produit::findOrFail($id);

        $produit->update([
            'en_promo' => false,
            'pourcentage_promo' => null,
            'date_debut_promo' => null,
            'date_fin_promo' => null
        ]);

        return $produit->fresh();
    }
}
