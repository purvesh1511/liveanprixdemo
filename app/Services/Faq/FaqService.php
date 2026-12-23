<?php

namespace App\Services\Faq;

use App\Models\Faq;
use App\Repositories\Faq\FaqRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class FaqService implements FaqServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['question', 'answer', 'page'];

    protected const DATATABLE_SORTABLE = ['question', 'page', 'is_active', 'sort_order', 'created_at'];

    public function __construct(
        protected FaqRepositoryInterface $repository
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

    public function getByPage(string $page): Collection
    {
        return $this->repository->getByPage($page);
    }

    public function getById(int $id): ?Faq
    {
        return $this->repository->find($id);
    }

    public function create(array $data): Faq
    {
        return DB::transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update(Faq $faq, array $data): Faq
    {
        return DB::transaction(function () use ($faq, $data) {
            return $this->repository->update($faq, $data);
        });
    }

    public function delete(Faq $faq): bool
    {
        return DB::transaction(function () use ($faq) {
            return $this->repository->delete($faq);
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
