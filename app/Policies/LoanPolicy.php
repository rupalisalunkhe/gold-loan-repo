<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LoanPolicy
{
    public function create(User $user)
    {
        return in_array($user->role, ['super_admin', 'admin']); // Only managers
    }

    public function update(User $user, Loan $loan)
    {
        return in_array($user->role, ['super_admin', 'admin']);
    }

    public function approve(User $user, Loan $loan)
    {
        return in_array($user->role, ['super_admin', 'admin']);
    }

    public function delete(User $user, Loan $loan)
    {
        return in_array($user->role, ['super_admin', 'admin']);
    }
}
