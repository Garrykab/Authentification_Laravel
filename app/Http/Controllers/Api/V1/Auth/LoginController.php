<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use ApiResponse;

    /**
     * Authentifie un utilisateur
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse('Identifiants invalides', null, 401);
        }

        // Récupérer l'utilisateur
        $user = Auth::user();

        // Vérifier si l'utilisateur a vérifié son email
        if (!$user->hasVerifiedEmail()) {
            return $this->errorResponse('Veuillez vérifier votre email avant de vous connecter', null, 403);
        }

        // Définir l'expiration du token
        $expirationMinutes = config('sanctum.expiration', 60 * 24 * 7); // 7 jours par défaut (10080 minutes)

        // Créer le token
        $tokenResult = $user->createToken('auth_token', ['*']);

        // Définir l'expiration si configurée
        $expiresAt = $expirationMinutes ? now()->addMinutes($expirationMinutes) : null;
        if ($expiresAt) {
            $tokenResult->accessToken->expires_at = $expiresAt;
            $tokenResult->accessToken->save();
        }

        $token = $tokenResult->plainTextToken;

        return $this->successResponse([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt?->toISOString(),
            'expires_in_minutes' => $expirationMinutes,
        ], 'Connexion réussie');
    }
}
