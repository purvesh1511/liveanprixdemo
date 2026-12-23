<?php

namespace App\Services\Faq;

use App\Models\Faq;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface FaqServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getByPage(string $page): Collection;

    public function getById(int $id): ?Faq;

    public function create(array $data): Faq;

    public function update(Faq $faq, array $data): Faq;

    public function delete(Faq $faq): bool;

    public function reorder(array $ids): void;
}
