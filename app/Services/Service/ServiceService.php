<?php

namespace App\Services\Service;

use App\Models\Service;
use App\Repositories\Service\ServiceRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ServiceService implements ServiceServiceInterface
{
    /** Columns that may be searched via the DataTables search box. */
    protected const DATATABLE_SEARCHABLE = ['title', 'slug', 'category', 'short_description'];

    /** Columns that may be ordered by, mapping to real DB columns only. */
    protected const DATATABLE_SORTABLE = ['title', 'slug', 'category', 'is_active', 'sort_order', 'created_at'];

    public function __construct(
        protected ServiceRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getOrdered();
    }

    public function getForDataTable(DataTableRequest $request): array
    {
        return DataTableQuery::apply(
            query: $this->repository->newQuery(),
            request: $request,
            searchable: self::DATATABLE_SEARCHABLE,
            sortable: self::DATATABLE_SORTABLE,
            defaultOrderBy: 'sort_order',
            defaultDirection: 'asc',
        );
    }

    public function getActive(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getActive($perPage);
    }

    public function getByCategory(string $category): Collection
    {
        return $this->repository->getByCategory($category);
    }

    public function getById(int $id): ?Service
    {
        return $this->repository->find($id);
    }

    public function create(array $data): Service
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(Service $service, array $data): Service
    {
        return DB::transaction(function () use ($service, $data) {
            return $this->repository->update($service, $data);
        });
    }

    public function delete(Service $service): bool
    {
        return DB::transaction(function () use ($service) {
            return $this->repository->delete($service);
        });
    }

    public function reorder(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) {
                $this->repository->update(
                    $this->repository->find($id),
                    ['sort_order' => $index + 1]
                );
            }
        });
    }
}
