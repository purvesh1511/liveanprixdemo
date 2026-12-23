<?php

namespace App\Repositories\BlogCategory;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface BlogCategoryRepositoryInterface extends RepositoryInterface
{
    public function getAll(): Collection;

    public function getActive(): Collection;
}
