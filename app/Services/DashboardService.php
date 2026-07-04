<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * DashboardService — aggregates statistics and chart data for the dashboard.
 */
class DashboardService
{
    /**
     * Get all headline statistics for today.
     */
    public function getTodayStats(): array
    {
        $totalActive    = Activity::active()->count();
        $todayUpdates   = DailyUpdate::today()->count();
        $todayDone      = DailyUpdate::today()->done()->count();
        $todayPending   = DailyUpdate::today()->pending()->count();
        $notUpdated     = $totalActive - min($todayUpdates, $totalActive);
        $completionRate = $totalActive > 0
            ? round(($todayDone / $totalActive) * 100)
            : 0;

        return compact(
            'totalActive',
            'todayUpdates',
            'todayDone',
            'todayPending',
            'notUpdated',
            'completionRate'
        );
    }

    /**
     * Get completion trend for the last 7 days (for line chart).
     * Returns: [['date' => '...', 'done' => N, 'pending' => N], ...]
     */
    public function getWeeklyTrend(): array
    {
        $days = collect(range(6, 0))->map(function ($daysAgo) {
            $date    = Carbon::today()->subDays($daysAgo);
            $done    = DailyUpdate::where('update_date', $date)->done()->count();
            $pending = DailyUpdate::where('update_date', $date)->pending()->count();

            return [
                'date'    => $date->format('D, M j'),
                'done'    => $done,
                'pending' => $pending,
            ];
        });

        return $days->values()->all();
    }

    /**
     * Get top contributing personnel by update count (last 30 days).
     */
    public function getTopPersonnel(int $limit = 5): Collection
    {
        return DailyUpdate::select('updated_by', DB::raw('count(*) as total_updates'))
            ->where('update_date', '>=', Carbon::today()->subDays(30))
            ->groupBy('updated_by')
            ->orderByDesc('total_updates')
            ->limit($limit)
            ->with('updater:id,name,department')
            ->get();
    }

    /**
     * Get the most recent updates across all activities.
     */
    public function getRecentUpdates(int $limit = 10): Collection
    {
        return DailyUpdate::with(['activity:id,title,category', 'updater:id,name,department'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get activities that have no update at all today (for pending reminders).
     */
    public function getUnupdatedActivitiesToday(): Collection
    {
        $updatedIds = DailyUpdate::today()->pluck('activity_id');

        return Activity::active()
            ->whereNotIn('id', $updatedIds)
            ->get();
    }

    /**
     * Get category breakdown for a pie chart.
     */
    public function getCategoryBreakdown(): array
    {
        return Activity::active()
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();
    }
}
