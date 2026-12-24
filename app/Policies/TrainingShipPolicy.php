<?php

namespace App\Policies;

use App\Models\TrainingShip;
use App\Models\User;

class TrainingShipPolicy
{
    public function viewAny(User $user, ?TrainingShip $ship = null): bool
    {
        return $user->isAdmin();
    }
}
