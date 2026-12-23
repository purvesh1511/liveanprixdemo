<?php

namespace App\Repositories\BlogCategory;

use App\Models\BlogCategory;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class BlogCategoryRepository extends BaseRepository implements BlogCategoryRepositoryInterface
{
    public function __construct(BlogCategory $model)
    {
        parent::__construct($model);
    }

    public function getAll(): Collection
    {
        return $this->model->withCount('posts')->latest()->get();
    }

    public function getActive(): Collection
    {
        return $this->model->where('is_active', true)->orderBy('name')->get();
    }
}
