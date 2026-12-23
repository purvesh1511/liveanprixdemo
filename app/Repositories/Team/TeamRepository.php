<?php

namespace App\Repositories\Team;

use App\Models\TeamMember;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamRepository extends BaseRepository implements TeamRepositoryInterface
{
    public function __construct(TeamMember $model)
    {
        parent::__construct($model);
    }

    public function getActive(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getOrdered(): Collection
    {
        return $this->model->orderBy('sort_order')->get();
    }
}
