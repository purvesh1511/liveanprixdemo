<?php

namespace App\Services\Portfolio;

use App\Models\Portfolio;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface PortfolioServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getByCategory(string $category): Collection;

    public function getById(int $id): ?Portfolio;

    public function create(array $data): Portfolio;

    public function update(Portfolio $portfolio, array $data): Portfolio;

    public function delete(Portfolio $portfolio): bool;

    public function reorder(array $ids): void;
}
