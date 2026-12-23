<?php

namespace App\Repositories\Team;

use App\Models\TeamMember;
use App\Repositories\BaseRepository;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TeamRepositoryInterface extends RepositoryInterface
{
    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getOrdered(): Collection;
}