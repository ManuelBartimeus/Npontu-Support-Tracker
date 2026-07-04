<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

/**
 * ReportService — builds filtered report data and summary statistics.
 */
class ReportService
{
    /**
     * Build an Eloquent query for daily updates based on filters.
     *
     * @param  array  $filters  Keys: start_date, end_date, user_id, activity_id, status
     */
    public function buildQuery(array $filters): Builder
    {
        $query = DailyUpdate::with([
            'activity:id,title,category,priority',
            'updater:id,name,email,department',
        ]);

        if (! empty($filters['start_date'])) {
            $query->where('update_date', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->where('update_date', '<=', $filters['end_date']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('updated_by', $filters['user_id']);
        }

        if (! empty($filters['activity_id'])) {
            $query->where('activity_id', $filters['activity_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderByDesc('update_date')->orderByDesc('created_at');
    }

    /**
     * Generate summary statistics from a collection of updates.
     */
    public function getSummary(Collection $updates): array
    {
        $total   = $updates->count();
        $done    = $updates->where('status', 'done')->count();
        $pending = $updates->where('status', 'pending')->count();
        $rate    = $total > 0 ? round(($done / $total) * 100) : 0;

        return compact('total', 'done', 'pending', 'rate');
    }

    /**
     * Group updates by personnel for the personnel breakdown section.
     */
    public function groupByPersonnel(Collection $updates): Collection
    {
        return $updates->groupBy('updated_by')->map(function ($userUpdates) {
            $user    = $userUpdates->first()->updater;
            $done    = $userUpdates->where('status', 'done')->count();
            $pending = $userUpdates->where('status', 'pending')->count();

            return [
                'user'    => $user,
                'total'   => $userUpdates->count(),
                'done'    => $done,
                'pending' => $pending,
            ];
        })->values();
    }

    /**
     * Get all users (for filter dropdown).
     */
    public function getAllUsers(): Collection
    {
        return User::orderBy('name')->get(['id', 'name', 'department']);
    }

    /**
     * Get all activities (for filter dropdown).
     */
    public function getAllActivities(): Collection
    {
        return Activity::active()->orderBy('title')->get(['id', 'title', 'category']);
    }
}
