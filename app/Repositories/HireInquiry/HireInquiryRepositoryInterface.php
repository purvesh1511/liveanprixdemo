<?php

namespace App\Repositories\HireInquiry;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface HireInquiryRepositoryInterface extends RepositoryInterface
{
    public function getAll(): Collection;

    public function unreadCount(): int;

    public function markRead(int $id): bool;
}
