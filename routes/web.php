<?php

use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('pages.welcome');
// });

Route::view('/', 'welcome')->name('welcome');
Route::post('/welcome', [App\Http\Controllers\connexionController::class, 'store'])->name('welcome');

Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
Route::post('/connexion', [App\Http\Controllers\connexionController::class, 'login'])->name('login.post');

Route::view('/cours', 'pages.cours')->name('cours');

// Route::view('/inscription', 'pages.inscription')->name('inscription');
Route::get('/inscription', [App\Http\Controllers\EtudiantController::class, 'create'])->name('inscription');
Route::post('/inscription', [App\Http\Controllers\EtudiantController::class, 'store'])->name('inscription');

Route::view('/besoin', 'pages.besoin')->name('besoin');

Route::view('/etudiant', 'pages.etudiant')->name('etudiant');

Route::view('/payement', 'pages.payement')->name('payement');

Route::view('/parametre', 'pages.parametre')->name('parametre');