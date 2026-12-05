<?php

namespace App\Repositories\Subscriber;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface SubscriberRepositoryInterface extends RepositoryInterface
{
    public function getAll(): Collection;

    public function activeCount(): int;
}
