<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardServiceInterface;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardServiceInterface $dashboardService
    ) {}

    public function index(): View
    {
        $stats = $this->dashboardService->getStats();
        $recentInquiries = $this->dashboardService->getRecentContactInquiries();
        $recentHires = $this->dashboardService->getRecentHireInquiries();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentHires'));
    }
}
