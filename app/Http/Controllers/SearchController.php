<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\DailyUpdate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * Global search across activities, daily updates, and users.
     */
    public function index(Request $request): View
    {
        $query = trim($request->input('q', ''));

        $activities = collect();
        $updates    = collect();
        $users      = collect();

        if (strlen($query) >= 2) {
            $activities = Activity::where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('category', 'like', "%{$query}%")
                ->with('creator:id,name')
                ->limit(10)
                ->get();

            $updates = DailyUpdate::where('remark', 'like', "%{$query}%")
                ->orWhereHas('updater', fn ($q) => $q->where('name', 'like', "%{$query}%"))
                ->orWhereHas('activity', fn ($q) => $q->where('title', 'like', "%{$query}%"))
                ->with(['activity:id,title', 'updater:id,name,department'])
                ->orderByDesc('created_at')
                ->limit(15)
                ->get();

            $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->orWhere('department', 'like', "%{$query}%")
                ->withCount('dailyUpdates')
                ->limit(10)
                ->get();
        }

        $totalResults = $activities->count() + $updates->count() + $users->count();

        return view('search.index', compact('query', 'activities', 'updates', 'users', 'totalResults'));
    }
}
