<?php

namespace App\Repositories\Faq;

use App\Models\Faq;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface FaqRepositoryInterface extends RepositoryInterface
{
    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getByPage(string $page): Collection;

    public function getOrdered(): Collection;
}