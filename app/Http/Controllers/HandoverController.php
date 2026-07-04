<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\DailyUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HandoverController extends Controller
{
    /**
     * Daily Handover Dashboard.
     * Shows all activities and their update status for a given date.
     */
    public function index(Request $request): View
    {
        // Resolve selected date from filter
        $dateFilter = $request->input('date_filter', 'today');
        $customDate = $request->input('custom_date');

        $selectedDate = match ($dateFilter) {
            'yesterday' => Carbon::yesterday(),
            'custom'    => $customDate ? Carbon::parse($customDate) : Carbon::today(),
            default     => Carbon::today(),
        };

        // All active activities
        $activities = Activity::active()
            ->with(['dailyUpdates' => function ($q) use ($selectedDate) {
                $q->where('update_date', $selectedDate->toDateString())
                  ->with('updater:id,name,department')
                  ->orderByDesc('created_at');
            }])
            ->orderBy('category')
            ->orderBy('title')
            ->get();

        // Annotate each activity with its latest update for the selected date
        $activities = $activities->map(function ($activity) {
            $activity->latestUpdate = $activity->dailyUpdates->first();
            return $activity;
        });

        // Summary for this date
        $total   = $activities->count();
        $done    = $activities->filter(fn($a) => optional($a->latestUpdate)->status === 'done')->count();
        $pending = $activities->filter(fn($a) => optional($a->latestUpdate)->status === 'pending')->count();
        $noUpdate = $activities->filter(fn($a) => is_null($a->latestUpdate))->count();
        $completionRate = $total > 0 ? round(($done / $total) * 100) : 0;

        // Timeline view: all updates for the day sorted by time
        $timeline = DailyUpdate::with(['activity:id,title,category', 'updater:id,name,department'])
            ->where('update_date', $selectedDate->toDateString())
            ->orderBy('created_at')
            ->get();

        return view('handover.index', compact(
            'activities',
            'selectedDate',
            'dateFilter',
            'customDate',
            'total',
            'done',
            'pending',
            'noUpdate',
            'completionRate',
            'timeline'
        ));
    }
}
