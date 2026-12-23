<?php

namespace App\Services\BlogCategory;

use App\Models\BlogCategory;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;

interface BlogCategoryServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getActive(): Collection;

    public function getById(int $id): ?BlogCategory;

    public function create(array $data): BlogCategory;

    public function update(BlogCategory $category, array $data): BlogCategory;

    public function delete(BlogCategory $category): bool;
}
