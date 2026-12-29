<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkLog;

class WorkLogPolicy
{
    public function view(User $user, WorkLog $workLog): bool
    {
        return $user->isAdmin() || $user->operator?->id === $workLog->operator_id;
    }

    public function update(User $user, WorkLog $workLog): bool
    {
        return $user->isAdmin() || $user->operator?->id === $workLog->operator_id;
    }
}
