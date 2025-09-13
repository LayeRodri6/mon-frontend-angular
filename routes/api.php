<?php

use App\Http\Controllers\AuthClientController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes publiques ESSENTIELLES pour Sanctum
Route::get('/sanctum/csrf-cookie', function () {
    return response()->json(['message' => 'CSRF cookie set']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/registerClient', [AuthClientController::class, 'register']);
Route::post('/loginClient', [AuthClientController::class, 'login']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Route utilisateur
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
    Route::get('/client/me', function (Request $request) {
        $user = $request->user();
        // Charger la relation client si elle existe
        $user->load('client');
        return response()->json([
            'user' => $user,
            'client' => $user->client
        ]);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logoutClient', [AuthClientController::class, 'logout']);

});


// Routes ADMIN seulement
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/categorie', CategorieController::class);
    Route::apiResource('/produit', ProduitController::class);
    Route::apiResource('/user', UserController::class);
    Route::patch('/user/{id}/role', [UserController::class, 'changeRole']);
});

// Routes ADMIN et EMPLOYE - SANS MIDDLEWARE ROLE
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/produit/{id}/start-promo', [ProduitController::class, 'startPromo']);
    Route::post('/produit/{id}/end-promo', [ProduitController::class, 'endPromo']);
});


//clients
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/commande', CommandeController::class);
    Route::get('/commande/user/{userId}', [CommandeController::class, 'getUserCommandes']);

    // Routes pour les factures
    Route::get('/factures/user/{userId}', [CommandeController::class, 'getUserFactures']);
    Route::get('/facture/{factureNumber}', [CommandeController::class, 'getFacture']);
    Route::get('/facture/{facture}/download', [CommandeController::class, 'downloadFacture'])->name('facture.download');
    Route::post('/contact', [ContactController::class, 'store']);
    Route::get('/contact/client/{clientId}', [ContactController::class, 'getClientMessages']);
});
