<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\PasswordUpdateRequest;
use App\Http\Requests\Api\V1\ProfileUpdateRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use ApiResponse;

    /**
     * Affiche le profil de l'utilisateur authentifié
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        return $this->successResponse([
            'user' => new UserResource(auth()->user()),
        ], 'Profil récupéré avec succès', 200);
    }

    /**
     * Met à jour le profil de l'utilisateur authentifié
     *
     * @param ProfileUpdateRequest $request
     * @return JsonResponse
     */
    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $user = $request->user();

        $user->update($request->validated());

        return $this->successResponse([
            'user' => new UserResource($user->fresh()),
        ], 'Profil mis à jour avec succès');
    }

    /**
     * Met à jour le mot de passe de l'utilisateur authentifié
     *
     * @param PasswordUpdateRequest $request
     * @return JsonResponse
     */
    public function updatePassword(PasswordUpdateRequest $request): JsonResponse
    {
        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->errorResponse('Le mot de passe actuel est incorrect');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return $this->successResponse(null, 'Mot de passe mis à jour avec succès');
    }

    /**
     * Rafraîchit les informations de l'utilisateur authentifié
     * Retourne les données utilisateur à jour depuis la base de données
     *
     * @return JsonResponse
     */
    public function refresh(): JsonResponse
    {
        $user = auth()->user()->fresh();

        return $this->successResponse([
            'user' => new UserResource($user),
        ], 'Informations utilisateur rafraîchies avec succès');
    }
}
