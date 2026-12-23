<?php

namespace App\Services\Auth;

use App\Models\User;

interface PasswordServiceInterface
{
    public function changePassword(User $user, string $password): User;
}
