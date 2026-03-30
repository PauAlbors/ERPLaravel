<?php

namespace App\Policies;

use App\Models\Comentari;
use App\Models\Ticket;
use App\Models\User;

class ComentariPolicy
{

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Ticket $ticket): bool
    {
        return $user->can('view', $ticket);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comentari $comentari): bool
    {
        $ticket = $comentari->ticket;

        if (!$ticket || !$user->can('view', $ticket)) {
            return false;
        }

        if (in_array($user->rol, ['ADMIN', 'GESTOR'], true)) {
            return true;
        }

        return (int) $comentari->user_id === (int) $user->id;
    }

}
