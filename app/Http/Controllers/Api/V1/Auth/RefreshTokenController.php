<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefreshTokenController extends Controller
{
    use ApiResponse;

    /**
     * Rafraîchit le token d'authentification
     * Supprime l'ancien token et en crée un nouveau
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();

        // Supprime le token actuel
        $request->user()->currentAccessToken()->delete();

        // Crée un nouveau token avec expiration
        $expirationMinutes = config('sanctum.expiration', 60 * 24 * 7); // 7 jours par défaut (10080 minutes)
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
        ], 'Token rafraîchi avec succès');
    }
}

