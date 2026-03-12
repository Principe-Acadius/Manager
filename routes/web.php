<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('categories/liste',              [CategorieController::class, 'liste'])->name('categories.liste');
    Route::get('categories/ajout',              [CategorieController::class, 'ajout'])->name('categories.ajout');
    Route::post('categories/ajout',             [CategorieController::class, 'store'])->name('categories.store');
    Route::get('categories/modifier/{category}',[CategorieController::class, 'modif'])->name('categories.modif');
    Route::put('categories/modifier/{category}',[CategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategorieController::class, 'destroy'])->name('categories.destroy');

    
    Route::get('products/liste',               [ProductController::class, 'liste'])->name('products.liste');
    Route::get('products/ajout',               [ProductController::class, 'ajout'])->name('products.ajout');
    Route::post('products/ajout',              [ProductController::class, 'store'])->name('products.store');
    Route::get('products/modifier/{product}',  [ProductController::class, 'modif'])->name('products.modif');
    Route::put('products/modifier/{product}',  [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/supprimer/{product}',[ProductController::class, 'supprimer'])->name('products.supprimer');

   
    Route::get('ventes/ajout',   [VenteController::class, 'ajout'])->name('ventes.ajout');
    Route::post('ventes/ajout',  [VenteController::class, 'store'])->name('ventes.store');
    Route::get('ventes/rapport', [VenteController::class, 'rapport'])->name('ventes.rapport');
    Route::get('ventes/liste',   [VenteController::class, 'liste'])->name('ventes.liste');
    Route::get('ventes/export-pdf', [VenteController::class, 'exportPdf'])->name('ventes.exportPdf');

    Route::get('ventes/accueil', [AccueilController::class,'index'])->name('ventes.accueil');
});

