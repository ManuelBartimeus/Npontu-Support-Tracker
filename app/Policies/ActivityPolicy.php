<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;

class ActivityPolicy
{
    /**
     * Any authenticated user can view activities.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Activity $activity): bool
    {
        return true;
    }

    /**
     * Only admins can create activities.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only admins can update activity definitions.
     */
    public function update(User $user, Activity $activity): bool
    {
        return $user->isAdmin();
    }

    /**
     * Only admins can delete activities.
     */
    public function delete(User $user, Activity $activity): bool
    {
        return $user->isAdmin();
    }
}
