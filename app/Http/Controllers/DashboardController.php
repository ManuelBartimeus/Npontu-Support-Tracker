<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index()
    {
        $stats          = $this->dashboardService->getTodayStats();
        $weeklyTrend    = $this->dashboardService->getWeeklyTrend();
        $topPersonnel   = $this->dashboardService->getTopPersonnel();
        $recentUpdates  = $this->dashboardService->getRecentUpdates();
        $unupdated      = $this->dashboardService->getUnupdatedActivitiesToday();
        $categoryBreakdown = $this->dashboardService->getCategoryBreakdown();

        return view('dashboard.index', compact(
            'stats',
            'weeklyTrend',
            'topPersonnel',
            'recentUpdates',
            'unupdated',
            'categoryBreakdown'
        ));
    }
}
