<?php

namespace App\Policies;

use App\Models\Livre;
use App\Models\User;

class LivrePolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Livre $livre): bool
    {
        return $user->id === $livre->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Livre $livre): bool
    {
        return $user->id === $livre->user_id;
    }
}
