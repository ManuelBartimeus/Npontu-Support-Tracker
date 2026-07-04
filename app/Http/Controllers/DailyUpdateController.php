<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDailyUpdateRequest;
use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DailyUpdateController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService
    ) {}

    /**
     * Show today's activities with their update statuses.
     */
    public function index(): View
    {
        $user       = auth()->user();
        $activities = Activity::active()
            ->with(['dailyUpdates' => function ($q) {
                $q->where('update_date', today());
            }, 'dailyUpdates.updater:id,name'])
            ->orderBy('category')
            ->orderBy('title')
            ->get();

        // Map to include today's update for current user
        $activities = $activities->map(function ($activity) use ($user) {
            $activity->myTodayUpdate = $activity->dailyUpdates
                ->where('updated_by', $user->id)
                ->first();
            return $activity;
        });

        return view('daily-updates.index', compact('activities'));
    }

    /**
     * Store a new daily update (or update existing via PUT).
     */
    public function store(StoreDailyUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $update = DailyUpdate::create([
            'activity_id' => $validated['activity_id'],
            'updated_by'  => auth()->id(),
            'status'      => $validated['status'],
            'remark'      => $validated['remark'],
            'update_date' => $validated['update_date'] ?? today(),
        ]);

        $this->auditService->logCreate($update);

        return redirect()->route('daily-updates.index')
            ->with('success', 'Activity update recorded successfully.');
    }

    /**
     * Update an existing daily update record.
     */
    public function update(StoreDailyUpdateRequest $request, DailyUpdate $dailyUpdate): RedirectResponse
    {
        // Ensure user can only edit their own updates
        if ($dailyUpdate->updated_by !== auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403, 'You can only edit your own updates.');
        }

        $original = $dailyUpdate->toArray();

        $dailyUpdate->update([
            'status' => $request->validated('status'),
            'remark' => $request->validated('remark'),
        ]);

        $this->auditService->logUpdate($dailyUpdate, $original);

        return redirect()->route('daily-updates.index')
            ->with('success', 'Update revised successfully.');
    }
}
