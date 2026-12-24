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

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, TrainingShip $ship): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, TrainingShip $ship): bool
    {
        return $user->isAdmin();
    }
}
