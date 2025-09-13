<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $produitId = $this->route('produit');

        return [
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('produit')->ignore($produitId)
            ],
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'allergenes' => 'nullable|string|max:255',
            'unite' => 'required|string|in:pièce,kg,g,litre',
            'categorie_id' => 'required|exists:categories,id'
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire',
            'nom.unique' => 'Ce produit existe déjà',
            'prix.required' => 'Le prix est obligatoire',
            'prix.min' => 'Le prix ne peut pas être négatif',
            'stock.required' => 'Le stock est obligatoire',
            'stock.min' => 'Le stock ne peut pas être négatif',
            'categorie_id.required' => 'La catégorie est obligatoire',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide',
            'image.image' => 'Le fichier doit être une image',
            'image.max' => 'L\'image ne doit pas dépasser 2MB',
            'unite.in' => 'L\'unité doit être parmi: pièce, kg, g, litre',
            'allergenes.max' => 'Les allergènes ne doivent pas dépasser 255 caractères'
        ];
    }
}
