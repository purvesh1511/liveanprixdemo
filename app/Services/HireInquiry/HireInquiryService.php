<?php

namespace App\Services\HireInquiry;

use App\Models\HireInquiry;
use App\Repositories\HireInquiry\HireInquiryRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class HireInquiryService implements HireInquiryServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['name', 'email', 'phone', 'service_type', 'company', 'message'];

    protected const DATATABLE_SORTABLE = ['name', 'email', 'phone', 'service_type', 'is_read', 'created_at'];

    public function __construct(
        protected HireInquiryRepositoryInterface $repository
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

    public function findOrFail(int $id): HireInquiry
    {
        return $this->repository->findOrFail($id);
    }

    public function markRead(int $id): HireInquiry
    {
        return DB::transaction(function () use ($id) {
            $this->repository->markRead($id);

            return $this->repository->findOrFail($id);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return $this->repository->delete($this->repository->findOrFail($id));
        });
    }

    public function unreadCount(): int
    {
        return $this->repository->unreadCount();
    }
}
