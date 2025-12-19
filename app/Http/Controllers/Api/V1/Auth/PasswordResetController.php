<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\PasswordResetRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    use ApiResponse;

    /**
     * Envoie un lien de réinitialisation de mot de passe
     *
     * @param PasswordResetRequest $request
     * @return JsonResponse
     */
    public function sendResetLink(PasswordResetRequest $request): JsonResponse
    {
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return $this->successResponse(null, 'Le lien de réinitialisation a été envoyé à votre adresse email.');
        }

        return $this->errorResponse('Impossible d\'envoyer le lien de réinitialisation', null, 400);
    }

    /**
     * Réinitialise le mot de passe
     *
     * @param PasswordResetRequest $request
     * @return JsonResponse
     */
    public function reset(PasswordResetRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->successResponse(null, 'Le mot de passe a été réinitialisé avec succès.');
        }

        return $this->errorResponse('Impossible de réinitialiser le mot de passe', [
            'email' => [__($status)],
        ], 400);
    }
}
