<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes API avec versioning
|
*/

// Version 1 de l'API
Route::prefix('v1')->group(function () {
    require __DIR__.'/api/v1.php';
});

