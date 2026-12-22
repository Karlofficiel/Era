<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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

Route::get('/connexion', function () {
    return view('connexion');
});