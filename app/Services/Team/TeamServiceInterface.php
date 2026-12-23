<?php

namespace App\Services\Team;

use App\Models\TeamMember;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TeamServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getById(int $id): ?TeamMember;

    public function create(array $data): TeamMember;

    public function update(TeamMember $member, array $data): TeamMember;

    public function delete(TeamMember $member): bool;

    public function reorder(array $ids): void;
}
