<?php

namespace App\Services\Blog;

use App\Models\BlogPost;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface BlogServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getPublished(int $perPage = 15): LengthAwarePaginator;

    public function getBySlug(string $slug): ?BlogPost;

    public function getById(int $id): ?BlogPost;

    public function create(array $data): BlogPost;

    public function update(BlogPost $post, array $data): BlogPost;

    public function delete(BlogPost $post): bool;
}
