<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Application $application): bool
    {
        return (bool) ($user->isAdmin() || $user->id === $application->user_id);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Application $application): bool
    {
        return (bool) ($application->user_id === $user->id && $application->isDraft());
    }

    /**
     * Determine whether the user can review the model.
     */
    public function review(User $user, Application $application): bool
    {
        return (bool) $user->isAdmin();
    }
}
