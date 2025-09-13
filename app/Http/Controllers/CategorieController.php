<?php

namespace App\Http\Controllers;
use App\Http\Requests\CategorieRequest;
use App\services\CategorieService;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    protected $categorieService;
    /**
     * @param $categorieService
     */

    public function __construct()
    {
        $this->categorieService = new CategorieService();
    }
    public function index()
    {
        $categorie = $this->categorieService->index();
        return response()->json($categorie, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategorieRequest $request)
    {
        $categorie = $this->categorieService->store($request->validated());
        return response()->json($categorie, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategorieRequest $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->categorieService->destroy($id);
        return response()->json('Supprimer avec succès ',204);
    }
}
