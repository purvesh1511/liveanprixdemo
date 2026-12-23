<?php

namespace App\Repositories\Dashboard;

use Illuminate\Database\Eloquent\Collection;

interface DashboardRepositoryInterface
{
    public function getStats(): array;

    public function getRecentContactInquiries(int $limit = 5): Collection;

    public function getRecentHireInquiries(int $limit = 5): Collection;
}
