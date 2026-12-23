<?php

namespace App\Services\Service;

use App\Models\Service;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ServiceServiceInterface
{
    public function getAll(): Collection;

    public function getForDataTable(DataTableRequest $request): array;

    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getByCategory(string $category): Collection;

    public function getById(int $id): ?Service;

    public function create(array $data): Service;

    public function update(Service $service, array $data): Service;

    public function delete(Service $service): bool;

    public function reorder(array $ids): void;
}
