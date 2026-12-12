<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProduitController;

Route::prefix('produits')->group(function () {

    // 1. Afficher tous les produits
    Route::get('/', [ProduitController::class, 'index']);

    // 2. Afficher un seul produit
    Route::get('/{id}', [ProduitController::class, 'show'])
        ->whereNumber('id');

    // 3. Ajouter un produit
    Route::post('/', [ProduitController::class, 'store']);

    // 4. Modifier complètement un produit
    Route::put('/{id}', [ProduitController::class, 'update'])
        ->whereNumber('id');

    // 5. Modifier partiellement un produit
    Route::patch('/{id}', [ProduitController::class, 'update'])
        ->whereNumber('id');

    // 6. Supprimer un produit
    Route::delete('/{id}', [ProduitController::class, 'destroy'])
        ->whereNumber('id');

});
