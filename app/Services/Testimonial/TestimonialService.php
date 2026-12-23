<?php

namespace App\Services\Testimonial;

use App\Models\Testimonial;
use App\Repositories\Testimonial\TestimonialRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TestimonialService implements TestimonialServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['name', 'role', 'message'];

    protected const DATATABLE_SORTABLE = ['name', 'role', 'stars', 'is_active', 'sort_order', 'created_at'];

    public function __construct(
        protected TestimonialRepositoryInterface $repository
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

    public function getById(int $id): ?Testimonial
    {
        return $this->repository->find($id);
    }

    public function create(array $data): Testimonial
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(Testimonial $testimonial, array $data): Testimonial
    {
        return DB::transaction(function () use ($testimonial, $data) {
            return $this->repository->update($testimonial, $data);
        });
    }

    public function delete(Testimonial $testimonial): bool
    {
        return DB::transaction(function () use ($testimonial) {
            return $this->repository->delete($testimonial);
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
