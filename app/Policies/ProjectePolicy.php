<?php

namespace App\Policies;

use App\Models\Projecte;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->rol, ['ADMIN', 'GESTOR', 'DESENVOLUPADOR', 'CLIENT'], true);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Projecte $projecte): bool
    {
        return match ($user->rol) {
            'ADMIN' => true,
            'GESTOR' => (int) $projecte->gestor_id === (int) $user->id,
            'DESENVOLUPADOR' => $projecte->projecte_user()->where('user_id', $user->id)->exists(),
            'CLIENT' => (int) $user->client_id === (int) $projecte->client_id,
            default => false,
        };
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->rol, ['ADMIN', 'GESTOR'], true);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Projecte $projecte): bool
    {
        return in_array($user->rol, ['ADMIN', 'GESTOR'], true);
    }
}
