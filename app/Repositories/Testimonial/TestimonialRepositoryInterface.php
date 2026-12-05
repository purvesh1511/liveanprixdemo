<?php

namespace App\Repositories\Testimonial;

use App\Models\Testimonial;
use App\Repositories\BaseRepository;
use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TestimonialRepositoryInterface extends RepositoryInterface
{
    public function getActive(int $perPage = 15): LengthAwarePaginator;

    public function getOrdered(): Collection;
}