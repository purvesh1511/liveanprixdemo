<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\DashboardRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DashboardService implements DashboardServiceInterface
{
    public function __construct(
        protected DashboardRepositoryInterface $repository
    ) {}

    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    public function getRecentContactInquiries(int $limit = 5): Collection
    {
        return $this->repository->getRecentContactInquiries($limit);
    }

    public function getRecentHireInquiries(int $limit = 5): Collection
    {
        return $this->repository->getRecentHireInquiries($limit);
    }
}
