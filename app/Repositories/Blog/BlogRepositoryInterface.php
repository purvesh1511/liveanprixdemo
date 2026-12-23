<?php

namespace App\Repositories\Blog;

use App\Models\BlogPost;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface BlogRepositoryInterface extends RepositoryInterface
{
    public function getAll(): Collection;

    public function getPublished(int $perPage = 15): LengthAwarePaginator;

    public function getBySlug(string $slug): ?BlogPost;
}
