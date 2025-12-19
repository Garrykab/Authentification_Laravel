<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;

class EmailVerificationController extends Controller
{
    use ApiResponse;

    /**
     * Vérifie l'email de l'utilisateur
     *
     * @param Request $request
     * @param string $uuid
     * @param string $hash
     * @return JsonResponse
     */
    public function verify(Request $request, string $uuid, string $hash): JsonResponse
    {
        $user = User::where('uuid', $uuid)->firstOrFail();

        if ($user->hasVerifiedEmail()) {
            return $this->successResponse(null, 'L\'email est déjà vérifié. Veuillez vous connecter.');
        }

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return $this->errorResponse('Lien de vérification invalide', null, 403);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return $this->successResponse(null, 'Email vérifié avec succès. Veuillez vous connecter.');
    }

    /**
     * Renvoie l'email de vérification (pour utilisateur authentifié)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function resend(Request $request): JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->errorResponse('L\'email est déjà vérifié', null, 400);
        }

        $request->user()->sendEmailVerificationNotification();

        return $this->successResponse(null, 'L\'email de vérification a été renvoyé. Veuillez vérifier votre boîte de réception et cliquer sur le lien pour activer votre compte.');
    }

    /**
     * Renvoie l'email de vérification (route publique)
     *
     * @param \App\Http\Requests\Api\V1\Auth\ResendVerificationRequest $request
     * @return JsonResponse
     */
    public function resendPublic(\App\Http\Requests\Api\V1\Auth\ResendVerificationRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        // Ne pas révéler si l'email existe ou non pour des raisons de sécurité
        // Si l'utilisateur existe et n'a pas vérifié son email, on envoie l'email
        if ($user && !$user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }

        // Toujours retourner le même message pour ne pas révéler si l'email existe
        return $this->successResponse(null, 'Si un compte existe avec cet email et n\'a pas encore été vérifié, un lien de vérification a été envoyé.');
    }
}
