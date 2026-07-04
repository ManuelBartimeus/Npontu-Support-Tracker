<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActivityController extends Controller
{
    // Predefined categories for the application domain
    public const CATEGORIES = [
        'Monitoring',
        'Verification',
        'Backup',
        'Security',
        'Infrastructure',
        'Database',
        'Application',
        'Reporting',
        'Communication',
        'General',
    ];

    public function __construct(
        private readonly AuditService $auditService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Activity::class);

        $activities = Activity::with('creator:id,name')
            ->orderByDesc('created_at')
            ->paginate(15);

        $categories = self::CATEGORIES;

        return view('activities.index', compact('activities', 'categories'));
    }

    public function create(): View
    {
        $this->authorize('create', Activity::class);

        $categories = self::CATEGORIES;
        $priorities = ['low', 'medium', 'high', 'critical'];

        return view('activities.create', compact('categories', 'priorities'));
    }

    public function store(StoreActivityRequest $request): RedirectResponse
    {
        $this->authorize('create', Activity::class);

        $activity = Activity::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
            'active'     => $request->boolean('active', true),
        ]);

        $this->auditService->logCreate($activity);

        return redirect()->route('activities.index')
            ->with('success', "Activity \"{$activity->title}\" created successfully.");
    }

    public function edit(Activity $activity): View
    {
        $this->authorize('update', $activity);

        $categories = self::CATEGORIES;
        $priorities = ['low', 'medium', 'high', 'critical'];

        return view('activities.edit', compact('activity', 'categories', 'priorities'));
    }

    public function update(UpdateActivityRequest $request, Activity $activity): RedirectResponse
    {
        $this->authorize('update', $activity);

        $original = $activity->toArray();

        $activity->update([
            ...$request->validated(),
            'active' => $request->boolean('active'),
        ]);

        $this->auditService->logUpdate($activity, $original);

        return redirect()->route('activities.index')
            ->with('success', "Activity \"{$activity->title}\" updated successfully.");
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $this->authorize('delete', $activity);

        $this->auditService->logDelete($activity);
        $title = $activity->title;
        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', "Activity \"{$title}\" deleted.");
    }
}
