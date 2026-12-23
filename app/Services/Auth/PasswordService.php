<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PasswordService implements PasswordServiceInterface
{
    public function __construct(
        protected UserRepositoryInterface $repository
    ) {}

    public function changePassword(User $user, string $password): User
    {
        return DB::transaction(function () use ($user, $password) {
            return $this->repository->updatePassword($user, $password);
        });
    }
}
