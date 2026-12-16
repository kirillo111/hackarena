<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

/**
 * Права доступу до заявок: квиток бачить лише його власник (або адміністратор).
 */
class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        return $application->user_id === $user->id || $user->isAdmin();
    }
}
