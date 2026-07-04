@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-subtitle', 'Filtered activity report with export options')

@section('content')

{{-- ═══════════════════ FILTER PANEL ═══════════════════ --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-5 mb-5">
    <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1.5">Start Date</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}"
                       class="w-full px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1.5">End Date</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}"
                       class="w-full px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1.5">Personnel</label>
                <select name="user_id" class="w-full px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">All Personnel</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1.5">Activity</label>
                <select name="activity_id" class="w-full px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">All Activities</option>
                    @foreach($activities as $activity)
                    <option value="{{ $activity->id }}" {{ ($filters['activity_id'] ?? '') == $activity->id ? 'selected' : '' }}>{{ Str::limit($activity->title, 35) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1.5">Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">All Statuses</option>
                    <option value="done" {{ ($filters['status'] ?? '') === 'done' ? 'selected' : '' }}>Done</option>
                    <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h4l2 2h10a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg>
                Apply Filters
            </button>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 rounded-lg hover:bg-gray-200 transition">Reset</a>

            <div class="ml-auto flex gap-2">
                <a href="{{ route('reports.export.pdf', $filters) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.export.excel', $filters) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Excel
                </a>
            </div>
        </div>
    </form>
</div>

{{-- ═══════════════════ SUMMARY CARDS ═══════════════════ --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    <div class="bg-white dark:bg-gray-900 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-800">
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Updates</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($summary['total']) }}</p>
    </div>
    <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 shadow-sm border border-emerald-100 dark:border-emerald-800/30">
        <p class="text-xs text-emerald-600 dark:text-emerald-400 mb-1">Done</p>
        <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($summary['done']) }}</p>
    </div>
    <div class="bg-amber-50 dark:bg-amber-900/20 rounded-xl p-4 shadow-sm border border-amber-100 dark:border-amber-800/30">
        <p class="text-xs text-amber-600 dark:text-amber-400 mb-1">Pending</p>
        <p class="text-2xl font-bold text-amber-700 dark:text-amber-300">{{ number_format($summary['pending']) }}</p>
    </div>
    <div class="bg-brand-50 dark:bg-brand-900/20 rounded-xl p-4 shadow-sm border border-brand-100 dark:border-brand-800/30">
        <p class="text-xs text-brand-600 dark:text-brand-400 mb-1">Completion Rate</p>
        <p class="text-2xl font-bold text-brand-700 dark:text-brand-300">{{ $summary['rate'] }}%</p>
    </div>
</div>

{{-- Personnel Breakdown --}}
@if($byPersonnel->isNotEmpty())
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-5 mb-5">
    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Personnel Breakdown</h3>
    <div class="space-y-3">
        @foreach($byPersonnel as $row)
        @php $rate = $row['total'] > 0 ? round(($row['done'] / $row['total']) * 100) : 0; @endphp
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr($row['user']->name ?? 'U', 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-0.5">
                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $row['user']->name ?? '—' }}</span>
                    <span class="text-xs text-gray-500 ml-2 flex-shrink-0">{{ $row['done'] }}/{{ $row['total'] }} ({{ $rate }}%)</span>
                </div>
                <div class="h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $rate >= 80 ? 'bg-emerald-500' : ($rate >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
                         style="width: {{ $rate }}%"></div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- ═══════════════════ DATA TABLE ═══════════════════ --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Detailed Records</h3>
        <span class="text-xs text-gray-400">{{ $updates->total() }} records</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50">
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Activity</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden sm:table-cell">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">Personnel</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden lg:table-cell">Remark</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden lg:table-cell">Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                @forelse($updates as $update)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <td class="px-6 py-3.5">
                        <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $update->update_date->format('M j, Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $update->update_date->format('D') }}</p>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="text-xs font-medium text-gray-800 dark:text-gray-200">{{ $update->activity->title ?? '—' }}</p>
                        <p class="text-xs text-gray-400">{{ $update->activity->category ?? '' }}</p>
                    </td>
                    <td class="px-4 py-3.5 hidden sm:table-cell">
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $update->getStatusBadgeClass() }}">
                            {{ $update->getStatusLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 hidden md:table-cell">
                        <p class="text-xs font-medium text-gray-800 dark:text-gray-200">{{ $update->updater->name ?? '—' }}</p>
                        <p class="text-xs text-gray-400">{{ $update->updater->department ?? '' }}</p>
                    </td>
                    <td class="px-4 py-3.5 hidden lg:table-cell max-w-xs">
                        <p class="text-xs text-gray-600 dark:text-gray-400 truncate">{{ $update->remark }}</p>
                    </td>
                    <td class="px-4 py-3.5 hidden lg:table-cell">
                        <p class="text-xs text-gray-500">{{ $update->created_at->format('H:i') }}</p>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12">
                        <p class="text-sm text-gray-400">No records match your filter criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($updates->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
        {{ $updates->links() }}
    </div>
    @endif
</div>
@endsection
