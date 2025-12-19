<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes v1
|--------------------------------------------------------------------------
|
| Routes d'authentification versionnées pour l'API v1
|
*/

// Routes publiques (sans authentification)
Route::prefix('auth')->middleware(['throttle:60,1'])->group(function () {
    // Inscription
    Route::post('/register', [App\Http\Controllers\Api\V1\Auth\RegisterController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('api.v1.auth.register');

    // Connexion
    Route::post('/login', [App\Http\Controllers\Api\V1\Auth\LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('api.v1.auth.login');

    // Réinitialisation de mot de passe
    Route::post('/password/forgot', [App\Http\Controllers\Api\V1\Auth\PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:3,1')
        ->name('api.v1.auth.password.forgot');

    Route::post('/password/reset', [App\Http\Controllers\Api\V1\Auth\PasswordResetController::class, 'reset'])
        ->middleware('throttle:3,1')
        ->name('api.v1.auth.password.reset');

    // Vérification d'email
    Route::get('/email/verify/{uuid}/{hash}', [App\Http\Controllers\Api\V1\Auth\EmailVerificationController::class, 'verify'])
        ->middleware(['signed'])
        ->name('api.v1.verification.verify');

    // Renvoyer l'email de vérification (route publique)
    Route::post('/email/verification-resend', [App\Http\Controllers\Api\V1\Auth\EmailVerificationController::class, 'resendPublic'])
        ->middleware(['throttle:6,1'])
        ->name('api.v1.verification.resend');

});

// Routes protégées (nécessitent authentification et email vérifié)
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    // Déconnexion
    Route::post('/auth/logout', [App\Http\Controllers\Api\V1\Auth\LogoutController::class, 'logout'])
        ->name('api.v1.auth.logout');

    // Rafraîchir le token
    Route::post('/auth/refresh', [App\Http\Controllers\Api\V1\Auth\RefreshTokenController::class, 'refresh'])
        ->name('api.v1.auth.refresh');

    // Renvoyer l'email de vérification (route authentifiée)
    Route::post('/email/verification-notification', [App\Http\Controllers\Api\V1\Auth\EmailVerificationController::class, 'resend'])
        ->name('api.v1.verification.send');

    // Profil utilisateur
    Route::prefix('user')->group(function () {
        Route::get('/', [App\Http\Controllers\Api\V1\ProfileController::class, 'show'])
            ->name('api.v1.user.show');

        Route::get('/refresh', [App\Http\Controllers\Api\V1\ProfileController::class, 'refresh'])
            ->name('api.v1.user.refresh');

        Route::put('/', [App\Http\Controllers\Api\V1\ProfileController::class, 'update'])
            ->name('api.v1.user.update');

        Route::put('/password', [App\Http\Controllers\Api\V1\ProfileController::class, 'updatePassword'])
            ->name('api.v1.user.password.update');
    });
});

