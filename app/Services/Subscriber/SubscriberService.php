<?php

namespace App\Services\Subscriber;

use App\Models\NewsletterSubscriber;
use App\Repositories\Subscriber\SubscriberRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SubscriberService implements SubscriberServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['email'];

    protected const DATATABLE_SORTABLE = ['email', 'is_active', 'created_at'];

    public function __construct(
        protected SubscriberRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function getForDataTable(DataTableRequest $request): array
    {
        return DataTableQuery::apply(
            query: $this->repository->newQuery(),
            request: $request,
            searchable: self::DATATABLE_SEARCHABLE,
            sortable: self::DATATABLE_SORTABLE,
            defaultOrderBy: 'created_at',
            defaultDirection: 'desc',
        );
    }

    public function findOrFail(int $id): NewsletterSubscriber
    {
        return $this->repository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return $this->repository->delete($this->repository->findOrFail($id));
        });
    }

    public function activeCount(): int
    {
        return $this->repository->activeCount();
    }
}
