<?php

namespace App\Policies;

use App\Models\BudgetProfile;
use App\Models\User;

class BudgetProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, BudgetProfile $budgetProfile): bool
    {
        return $user->id === $budgetProfile->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, BudgetProfile $budgetProfile): bool
    {
        return $user->id === $budgetProfile->user_id;
    }

    public function delete(User $user, BudgetProfile $budgetProfile): bool
    {
        return $user->id === $budgetProfile->user_id;
    }
}
