<?php

namespace App\services;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieService
{
    public function index()
    {
        $categorie = Categorie::all();
        return $categorie;
    }


    public function store(array $request)
    {
        try {
            return Categorie::create($request);
        } catch (\Exception $e) {
            Log::error('Erreur création catégorie: ' . $e->getMessage());
            throw $e;
        }
    }

    public function show(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        Categorie::destroy($id);
    }

}
