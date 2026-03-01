<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    /**
     * Handle the User "creating" event.
     * Auto-generate UUID if not set.
     */
    public function creating(User $user): void
    {
        if (empty($user->uuid)) {
            $user->uuid = (string) Str::uuid();
        }
    }

    /**
     * Handle the User "deleting" event.
     * Revoke all tokens on soft delete.
     */
    public function deleting(User $user): void
    {
        $user->tokens()->delete();
    }
}
