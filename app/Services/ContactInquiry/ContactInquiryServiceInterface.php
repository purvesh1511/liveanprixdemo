<?php

namespace App\Services\ContactInquiry;

use App\Models\ContactInquiry;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;

interface ContactInquiryServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function findOrFail(int $id): ContactInquiry;

    public function markRead(int $id): ContactInquiry;

    public function delete(int $id): bool;

    public function unreadCount(): int;
}
