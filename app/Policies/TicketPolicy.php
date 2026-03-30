<?php

namespace App\Policies;

use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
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
    public function view(User $user, Ticket $ticket): bool
    {
        $projecte = $ticket->projecte;

        if (!$projecte) {
            return false;
        }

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
    public function create(User $user, Projecte $projecte): bool
    {
        return match ($user->rol) {
            'ADMIN' => true,
            'GESTOR' => (int) $projecte->gestor_id === (int) $user->id,
            'DESENVOLUPADOR' => $projecte->projecte_user()->where('user_id', $user->id)->exists(),
            default => false,
        };
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        $projecte = $ticket->projecte;

        if (!$projecte) {
            return false;
        }

        return match ($user->rol) {
            'ADMIN' => true,
            'GESTOR' => (int) $projecte->gestor_id === (int) $user->id,
            'DESENVOLUPADOR' => $projecte->projecte_user()->where('user_id', $user->id)->exists(),
            default => false,
        };
    }
}
