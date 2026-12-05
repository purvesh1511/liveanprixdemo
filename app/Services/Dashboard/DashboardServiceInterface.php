<?php

namespace App\Services\Dashboard;

use Illuminate\Database\Eloquent\Collection;

interface DashboardServiceInterface
{
    public function getStats(): array;

    public function getRecentContactInquiries(int $limit = 5): Collection;

    public function getRecentHireInquiries(int $limit = 5): Collection;
}
