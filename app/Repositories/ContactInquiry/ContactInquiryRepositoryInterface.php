<?php

namespace App\Repositories\ContactInquiry;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface ContactInquiryRepositoryInterface extends RepositoryInterface
{
    public function getAll(): Collection;

    public function unreadCount(): int;

    public function markRead(int $id): bool;
}
