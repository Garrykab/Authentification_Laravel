<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route factice pour éviter l'erreur "Route [login] not defined" 
// (utilisée uniquement par le middleware d'authentification pour les routes web)
Route::get('/login', function () {
    return redirect('/');
})->name('login');
