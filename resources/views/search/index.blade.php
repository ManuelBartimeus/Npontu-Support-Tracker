@extends('layouts.app')
@section('title', 'Search')
@section('page-title', 'Search')
@section('page-subtitle', $query ? "Results for \"$query\"" : 'Search activities, personnel, and updates')

@section('content')

{{-- Search Bar --}}
<form method="GET" action="{{ route('search') }}" class="mb-6">
    <div class="relative max-w-2xl">
        <input type="text" name="q" value="{{ $query }}"
               id="globalSearch"
               placeholder="Search by activity, personnel, remark, or status..."
               autofocus
               class="w-full pl-12 pr-4 py-4 text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl text-gray-900 dark:text-white placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition text-base">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        @if($query)
        <a href="{{ route('search') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </a>
        @endif
    </div>
</form>

@if($query)

{{-- Result count --}}
<p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
    Found <span class="font-bold text-gray-900 dark:text-white">{{ $totalResults }}</span> results for
    "<span class="text-brand-600">{{ $query }}</span>"
</p>

{{-- ─── Activities ─────────────────────────────────────────────── --}}
@if($activities->isNotEmpty())
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 mb-5 overflow-hidden">
    <div class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Activities</h3>
        <span class="ml-auto text-xs text-gray-400">{{ $activities->count() }} found</span>
    </div>
    <div class="divide-y divide-gray-50 dark:divide-gray-800">
        @foreach($activities as $activity)
        <div class="flex items-center gap-4 px-6 py-3.5 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $activity->title }}</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-xs text-gray-400">{{ $activity->category }}</span>
                    <span class="text-xs px-1.5 py-0.5 rounded border {{ $activity->getPriorityColorClass() }}">{{ $activity->getPriorityLabel() }}</span>
                </div>
            </div>
            <a href="{{ route('daily-updates.index') }}" class="text-xs text-brand-500 hover:text-brand-600 font-medium flex-shrink-0">Log Update →</a>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ─── Recent Updates ──────────────────────────────────────────── --}}
@if($updates->isNotEmpty())
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 mb-5 overflow-hidden">
    <div class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
            <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Updates</h3>
        <span class="ml-auto text-xs text-gray-400">{{ $updates->count() }} found</span>
    </div>
    <div class="divide-y divide-gray-50 dark:divide-gray-800">
        @foreach($updates as $update)
        <div class="flex items-start gap-3 px-6 py-3.5 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">
                {{ strtoupper(substr($update->updater->name ?? 'U', 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200">{{ $update->updater->name ?? '—' }}</span>
                    <span class="text-xs {{ $update->getStatusBadgeClass() }} border rounded-full px-2 py-0.5">{{ $update->getStatusLabel() }}</span>
                    <span class="text-xs text-gray-400 ml-auto">{{ $update->update_date->format('M j') }}</span>
                </div>
                <p class="text-xs font-medium text-indigo-600 dark:text-indigo-400">{{ $update->activity->title ?? '—' }}</p>
                <p class="text-xs text-gray-400 truncate mt-0.5">{{ $update->remark }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ─── Personnel ───────────────────────────────────────────────── --}}
@if($users->isNotEmpty())
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="px-6 py-3.5 border-b border-gray-100 dark:border-gray-800 flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-violet-100 dark:bg-violet-900/30 flex items-center justify-center">
            <svg class="w-3.5 h-3.5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Personnel</h3>
        <span class="ml-auto text-xs text-gray-400">{{ $users->count() }} found</span>
    </div>
    <div class="divide-y divide-gray-50 dark:divide-gray-800">
        @foreach($users as $user)
        <div class="flex items-center gap-3 px-6 py-3.5 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                <p class="text-xs text-gray-400">{{ $user->email }} · {{ $user->department ?? 'No dept' }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $user->daily_updates_count }}</p>
                <p class="text-xs text-gray-400">updates</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- No results --}}
@if($totalResults === 0)
<div class="text-center py-20">
    <svg class="w-16 h-16 text-gray-200 dark:text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">No results found</h3>
    <p class="text-sm text-gray-400">No matches found for "{{ $query }}". Try different keywords.</p>
</div>
@endif

@else
{{-- Empty state --}}
<div class="text-center py-20">
    <svg class="w-16 h-16 text-gray-200 dark:text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
    </svg>
    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Search Support Tracker</h3>
    <p class="text-sm text-gray-400">Search across activities, updates, and personnel</p>
</div>
@endif

@endsection
