<?php

namespace App\Repositories\Blog;

use App\Models\BlogPost;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogRepository extends BaseRepository implements BlogRepositoryInterface
{
    public function __construct(BlogPost $model)
    {
        parent::__construct($model);
    }

    public function getAll(): Collection
    {
        return $this->model->with('category')->latest()->get();
    }

    public function getPublished(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with('category')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getBySlug(string $slug): ?BlogPost
    {
        return $this->model->with('category')->where('slug', $slug)->first();
    }
}
