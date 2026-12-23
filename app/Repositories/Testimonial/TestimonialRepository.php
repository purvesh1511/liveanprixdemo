<?php

namespace App\Repositories\Testimonial;

use App\Models\Testimonial;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TestimonialRepository extends BaseRepository implements TestimonialRepositoryInterface
{
    public function __construct(Testimonial $model)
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
