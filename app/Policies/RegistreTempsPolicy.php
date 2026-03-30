<?php

namespace App\Policies;

use App\Models\RegistreTemps;
use App\Models\Ticket;
use App\Models\User;

class RegistreTempsPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Ticket $ticket): bool
    {
        return $user->rol === 'DESENVOLUPADOR'
            && (int) $ticket->assignat_a === (int) $user->id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RegistreTemps $registreTemps): bool
    {
        $ticket = $registreTemps->ticket;

        if (!$ticket) {
            return false;
        }

        return $user->rol === 'DESENVOLUPADOR'
            && (int) $ticket->assignat_a === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RegistreTemps $registreTemps): bool
    {
        $ticket = $registreTemps->ticket;

        if (!$ticket) {
            return false;
        }

        return $user->rol === 'DESENVOLUPADOR'
            && (int) $ticket->assignat_a === (int) $user->id;
    }
}


