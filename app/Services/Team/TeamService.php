<?php

namespace App\Services\Team;

use App\Models\TeamMember;
use App\Repositories\Team\TeamRepositoryInterface;
use App\Support\DataTables\DataTableQuery;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeamService implements TeamServiceInterface
{
    protected const DATATABLE_SEARCHABLE = ['name', 'role', 'bio', 'experience'];

    protected const DATATABLE_SORTABLE = ['name', 'role', 'is_active', 'sort_order', 'created_at'];

    public function __construct(
        protected TeamRepositoryInterface $repository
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

    public function getById(int $id): ?TeamMember
    {
        return $this->repository->find($id);
    }

    public function create(array $data): TeamMember
    {
        return DB::transaction(function () use ($data) {
            $data = $this->handleImageUpload($data);

            return $this->repository->create($data);
        });
    }

    public function update(TeamMember $member, array $data): TeamMember
    {
        return DB::transaction(function () use ($member, $data) {
            if (($data['image'] ?? null) instanceof UploadedFile) {
                $this->deleteImage($member);
                $data = $this->handleImageUpload($data);
            }

            return $this->repository->update($member, $data);
        });
    }

    public function delete(TeamMember $member): bool
    {
        return DB::transaction(function () use ($member) {
            $this->deleteImage($member);

            return $this->repository->delete($member);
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
            $data['image'] = $data['image']->store('team', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }

    protected function deleteImage(TeamMember $member): void
    {
        if ($member->image && ! str_starts_with($member->image, 'http')) {
            Storage::disk('public')->delete($member->image);
        }
    }
}
