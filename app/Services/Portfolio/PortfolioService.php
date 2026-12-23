<?php

namespace App\Services\Portfolio;

use App\Models\Portfolio;
use App\Repositories\Portfolio\PortfolioRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PortfolioService implements PortfolioServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['title', 'slug', 'category', 'type', 'technology', 'subtitle'];

    protected const DATATABLE_SORTABLE = ['title', 'category', 'type', 'is_active', 'sort_order', 'created_at'];

    public function __construct(
        protected PortfolioRepositoryInterface $repository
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

    public function getById(int $id): ?Portfolio
    {
        return $this->repository->find($id);
    }

    public function create(array $data): Portfolio
    {
        return DB::transaction(function () use ($data) {
            $data = $this->handleImageUpload($data);

            return $this->repository->create($data);
        });
    }

    public function update(Portfolio $portfolio, array $data): Portfolio
    {
        return DB::transaction(function () use ($portfolio, $data) {
            if (($data['image'] ?? null) instanceof UploadedFile) {
                $this->deleteImage($portfolio);
                $data = $this->handleImageUpload($data);
            }

            return $this->repository->update($portfolio, $data);
        });
    }

    public function delete(Portfolio $portfolio): bool
    {
        return DB::transaction(function () use ($portfolio) {
            $this->deleteImage($portfolio);

            return $this->repository->delete($portfolio);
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

    protected function handleImageUpload(array $data): array
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $data['image']->store('portfolios', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }

    protected function deleteImage(Portfolio $portfolio): void
    {
        if ($portfolio->image && ! str_starts_with($portfolio->image, 'http')) {
            Storage::disk('public')->delete($portfolio->image);
        }
    }
}
