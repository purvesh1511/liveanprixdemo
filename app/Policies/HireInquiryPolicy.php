<?php

namespace App\Policies;

use App\Models\HireInquiry;
use App\Models\User;

class HireInquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, HireInquiry $inquiry): bool
    {
        return (bool) $user->is_admin;
    }

    public function update(User $user, HireInquiry $inquiry): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, HireInquiry $inquiry): bool
    {
        return (bool) $user->is_admin;
    }
}
