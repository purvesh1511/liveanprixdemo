<?php

namespace App\Repositories\Portfolio;

use App\Models\Portfolio;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PortfolioRepository extends BaseRepository implements PortfolioRepositoryInterface
{
    public function __construct(Portfolio $model)
    {
        parent::__construct($model);
    }

    public function getActive(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getByCategory(string $category): Collection
    {
        return $this->model->where('category', $category)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getOrdered(): Collection
    {
        return $this->model->orderBy('sort_order')->get();
    }
}
