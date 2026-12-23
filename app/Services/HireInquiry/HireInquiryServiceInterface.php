<?php

namespace App\Services\HireInquiry;

use App\Models\HireInquiry;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;

interface HireInquiryServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function findOrFail(int $id): HireInquiry;

    public function markRead(int $id): HireInquiry;

    public function delete(int $id): bool;

    public function unreadCount(): int;
}
