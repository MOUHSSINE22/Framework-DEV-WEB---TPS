<?php

use Illuminate\Support\Facades\Route;
// Import du contrôleur pour pouvoir écrire PageController::class
use App\Http\Controllers\PageController;

// [PageController::class, 'accueil'] : appeler la méthode accueil() du contrôleur
// ->name('accueil') : donne un nom à la route, utilisé par route('accueil') dans les vues
Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
// Chaque URL appelle la méthode du même nom dans PageController
// et reçoit un nom utilisable avec route('...') dans les vues
Route::get('/fournisseurs', [PageController::class, 'fournisseurs'])->name('fournisseurs');
Route::get('/articles', [PageController::class, 'articles'])->name('articles');
Route::get('/clients', [PageController::class, 'clients'])->name('clients');
Route::get('/commandes', [PageController::class, 'commandes'])->name('commandes');