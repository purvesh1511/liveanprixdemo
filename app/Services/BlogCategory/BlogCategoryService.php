<?php

namespace App\Services\BlogCategory;

use App\Models\BlogCategory;
use App\Repositories\BlogCategory\BlogCategoryRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BlogCategoryService implements BlogCategoryServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['name', 'slug', 'description'];

    protected const DATATABLE_SORTABLE = ['name', 'slug', 'is_active', 'posts_count', 'created_at'];

    public function __construct(
        protected BlogCategoryRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getForDataTable(DataTableRequest $request): array
    {
        return DataTableQuery::apply(
            query: $this->repository->newQuery()->withCount('posts'),
            request: $request,
            searchable: self::DATATABLE_SEARCHABLE,
            sortable: self::DATATABLE_SORTABLE,
            defaultOrderBy: 'name',
            defaultDirection: 'asc',
        );
    }

    public function getActive(): Collection
    {
        return $this->repository->getActive();
    }

    public function getById(int $id): ?BlogCategory
    {
        return $this->repository->find($id);
    }

    public function create(array $data): BlogCategory
    {
        return DB::transaction(fn () => $this->repository->create($data));
    }

    public function update(BlogCategory $category, array $data): BlogCategory
    {
        return DB::transaction(fn () => $this->repository->update($category, $data));
    }

    public function delete(BlogCategory $category): bool
    {
        return DB::transaction(fn () => $this->repository->delete($category));
    }
}
