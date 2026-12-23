<?php

namespace App\Services\Testimonial;

use App\Models\Testimonial;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TestimonialServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getById(int $id): ?Testimonial;

    public function create(array $data): Testimonial;

    public function update(Testimonial $testimonial, array $data): Testimonial;

    public function delete(Testimonial $testimonial): bool;

    public function reorder(array $ids): void;
}
