<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConnexionController;

Route::view('/connexion', 'connexion')->name('login');
Route::post('/connexion', [ConnexionController::class, 'connecter']);
















Route::get('/', function () {
    return view('sidebar');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/vue', function () {
        return view('vue');
});

Route::get('/activites', function () {
    return view('activites');
});

Route::get('/annonces', function () {
    return view('annonces');
});

Route::get('/parametres', function () {
    return view('/parametres');
});

Route::get('/git-award', function () {
    return view('git-award');
});



Route::get('/ajout-etudiant', function () {
    return view('ajout-etudiant');
});