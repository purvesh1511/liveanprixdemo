<?php

namespace App\Policies;

use App\Models\TeamMember;
use App\Models\User;

class TeamPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, TeamMember $member): bool
    {
        return (bool) $user->is_admin;
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function update(User $user, TeamMember $member): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, TeamMember $member): bool
    {
        return (bool) $user->is_admin;
    }

    public function reorder(User $user): bool
    {
        return (bool) $user->is_admin;
    }
}
