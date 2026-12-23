<?php

namespace App\Repositories\Faq;

use App\Models\Faq;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class FaqRepository extends BaseRepository implements FaqRepositoryInterface
{
    public function __construct(Faq $model)
    {
        parent::__construct($model);
    }

    public function getActive(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('is_active', true)
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function getByPage(string $page): Collection
    {
        return $this->model->where('page', $page)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getOrdered(): Collection
    {
        return $this->model->orderBy('sort_order')->get();
    }
}
