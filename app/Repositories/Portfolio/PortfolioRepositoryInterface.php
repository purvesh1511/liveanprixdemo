<?php

namespace App\Repositories\Portfolio;

use App\Models\Portfolio;
use App\Repositories\BaseRepository;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface PortfolioRepositoryInterface extends RepositoryInterface
{
    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getByCategory(string $category): Collection;

    public function getOrdered(): Collection;
}