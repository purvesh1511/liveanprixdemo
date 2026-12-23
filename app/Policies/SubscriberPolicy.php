<?php

namespace App\Policies;

use App\Models\NewsletterSubscriber;
use App\Models\User;

class SubscriberPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, NewsletterSubscriber $subscriber): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, NewsletterSubscriber $subscriber): bool
    {
        return (bool) $user->is_admin;
    }
}
