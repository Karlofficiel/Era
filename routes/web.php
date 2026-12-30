<?php

use App\Http\Controllers\ConnexionController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\ActiviteController;
use Illuminate\Support\Facades\Route;

Route::view('/connexion', 'connexion')->name('login');
Route::post('/connexion', [ConnexionController::class, 'connecter']);

Route::redirect('/', '/connexion');

// Tous les utilisateurs connectés
Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfilController::class, 'edit']);
    Route::put('/profil', [ProfilController::class, 'update']);
    
    Route::view('/git-award', 'git-award');
});

// Admin seulement
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::view('/vue', 'vue');

     Route::resource('activites', ActiviteController::class)
        ->parameters(['activites' => 'activite'])
        ->except(['create', 'show']);

    Route::resource('annonces', AnnonceController::class)
    ->parameters(['annonces' => 'annonce'])
    ->except(['create', 'show']);


    Route::view('/parametres', 'parametres');
    Route::view('/ajout-etudiant', 'ajout-etudiant');
});