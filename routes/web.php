<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\CatalogController;
use App\Models\Page;
use App\Models\Products;



Route::get('/', function () {
    $featuredProducts = Products::where('is_featured', true)
        ->latest()
        ->take(4)
        ->get();

    return view('home', compact('featuredProducts'));
})->name('home');

Route::get('/posts', [PostController::class, 'index']);

Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogue/produit/{id}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/devis', [QuoteController::class, 'index'])->name('quote.index');
Route::post('/devis/ajouter', [QuoteController::class, 'add'])->name('quote.add');


Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    return view('page', compact('page'));
});

Route::get('/produits', function () {
    return 'Page catalogue à créer';
})->name('products.index');

Route::get('/produits/{product}', function ($product) {
    return 'Fiche produit ' . $product;
})->name('products.show');

Route::get('/contact', function () {
    return 'Page contact à créer';
})->name('contact');

