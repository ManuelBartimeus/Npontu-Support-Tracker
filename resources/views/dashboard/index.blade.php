@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview for ' . today()->format('l, F j, Y'))

@section('content')
<div class="space-y-6">

    {{-- ═══════════════════ HEADLINE STATS ═══════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Completion Rate --}}
        <div class="col-span-2 lg:col-span-1 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl p-5 text-white shadow-lg shadow-indigo-500/20 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -translate-y-6 translate-x-6"></div>
            <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full translate-y-4 -translate-x-4"></div>
            <div class="relative z-10">
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-1">Completion Rate</p>
                <p class="text-4xl font-extrabold">{{ $stats['completionRate'] }}<span class="text-2xl">%</span></p>
                <div class="mt-3 bg-white/20 rounded-full h-1.5">
                    <div class="bg-white rounded-full h-1.5 transition-all duration-700" style="width: {{ $stats['completionRate'] }}%"></div>
                </div>
                <p class="text-indigo-200 text-xs mt-2">{{ $stats['todayDone'] }} of {{ $stats['totalActive'] }} activities done today</p>
            </div>
        </div>

        {{-- Total Activities --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Total Activities</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['totalActive'] }}</p>
                    <p class="text-gray-400 text-xs mt-1">Active & tracked</p>
                </div>
                <div class="w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Done Today --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Done Today</p>
                    <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['todayDone'] }}</p>
                    <p class="text-gray-400 text-xs mt-1">Completed updates</p>
                </div>
                <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Pending / Not Updated --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Pending / No Update</p>
                    <p class="text-3xl font-bold text-amber-500 dark:text-amber-400">{{ $stats['todayPending'] + $stats['notUpdated'] }}</p>
                    <p class="text-gray-400 text-xs mt-1">{{ $stats['todayPending'] }} pending · {{ $stats['notUpdated'] }} not started</p>
                </div>
                <div class="w-10 h-10 bg-amber-50 dark:bg-amber-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════ CHARTS ROW ═══════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Weekly Trend (Line Chart) --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">7-Day Completion Trend</h3>
                    <p class="text-xs text-gray-400">Done vs Pending over the past week</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5 text-gray-500"><span class="w-3 h-3 rounded-full bg-emerald-500"></span>Done</span>
                    <span class="flex items-center gap-1.5 text-gray-500"><span class="w-3 h-3 rounded-full bg-amber-400"></span>Pending</span>
                </div>
            </div>
            <div class="h-56">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        {{-- Category Breakdown (Doughnut) --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-1">Activity Categories</h3>
            <p class="text-xs text-gray-400 mb-4">Distribution by category</p>
            <div class="h-44">
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="mt-3 space-y-1 max-h-28 overflow-y-auto">
                @foreach($categoryBreakdown as $cat => $count)
                <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400">
                    <span class="truncate">{{ $cat }}</span>
                    <span class="font-semibold ml-2 flex-shrink-0">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════ ACTIVITIES NOT UPDATED + RECENT UPDATES ═══════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

        {{-- Unupdated Activities Reminder --}}
        @if($unupdated->isNotEmpty())
        <div class="lg:col-span-2 bg-amber-50 dark:bg-amber-900/10 rounded-2xl p-5 border border-amber-200 dark:border-amber-800/50">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-7 h-7 bg-amber-400 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">Not Updated Today</h3>
                    <p class="text-xs text-amber-600 dark:text-amber-400">{{ $unupdated->count() }} activities need attention</p>
                </div>
            </div>
            <div class="space-y-2 max-h-64 overflow-y-auto">
                @foreach($unupdated as $activity)
                <a href="{{ route('daily-updates.index') }}"
                   class="flex items-center gap-2 p-2.5 bg-white dark:bg-gray-900 rounded-xl border border-amber-100 dark:border-amber-800/30 hover:border-amber-300 transition group">
                    <div class="w-2 h-2 rounded-full bg-gray-300 flex-shrink-0"></div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-medium text-gray-800 dark:text-gray-200 truncate">{{ $activity->title }}</p>
                        <p class="text-xs text-gray-400">{{ $activity->category }}</p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-amber-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recent Updates Feed --}}
        <div class="{{ $unupdated->isNotEmpty() ? 'lg:col-span-3' : 'lg:col-span-5' }} bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Recent Updates</h3>
                    <p class="text-xs text-gray-400">Latest activity across all personnel</p>
                </div>
                <a href="{{ route('handover.index') }}" class="text-xs text-brand-500 hover:text-brand-600 font-medium">View handover →</a>
            </div>
            <div class="space-y-2 max-h-72 overflow-y-auto">
                @forelse($recentUpdates as $update)
                <div class="flex items-start gap-3 py-2.5 border-b border-gray-50 dark:border-gray-800 last:border-0">
                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">
                        {{ strtoupper(substr($update->updater->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200">{{ $update->updater->name ?? 'Unknown' }}</span>
                            <span class="text-xs {{ $update->getStatusBadgeClass() }} border rounded-full px-2 py-0.5 font-medium">{{ $update->getStatusLabel() }}</span>
                        </div>
                        <p class="text-xs font-medium text-indigo-600 dark:text-indigo-400 mt-0.5 truncate">{{ $update->activity->title ?? '—' }}</p>
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ Str::limit($update->remark, 80) }}</p>
                    </div>
                    <span class="text-xs text-gray-400 flex-shrink-0 mt-0.5">{{ $update->created_at->diffForHumans(short: true) }}</span>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-10 h-10 text-gray-200 dark:text-gray-700 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-xs text-gray-400">No updates yet today</p>
                    <a href="{{ route('daily-updates.index') }}" class="inline-flex items-center gap-1 mt-2 text-xs text-brand-500 hover:text-brand-600 font-medium">
                        Log first update →
                    </a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ═══════════════════ TOP PERSONNEL ═══════════════════ --}}
    @if($topPersonnel->isNotEmpty())
    <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Top Contributors</h3>
                <p class="text-xs text-gray-400">Most active personnel in the last 30 days</p>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
            @foreach($topPersonnel as $idx => $personnel)
            <div class="text-center p-3 bg-gray-50 dark:bg-gray-800 rounded-xl">
                <div class="relative inline-block mb-2">
                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white font-bold text-sm mx-auto">
                        {{ strtoupper(substr($personnel->updater->name ?? 'U', 0, 2)) }}
                    </div>
                    @if($idx === 0)
                    <span class="absolute -top-1 -right-1 text-sm">🏆</span>
                    @endif
                </div>
                <p class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $personnel->updater->name ?? '—' }}</p>
                <p class="text-xs text-gray-400 truncate">{{ $personnel->updater->department ?? '—' }}</p>
                <p class="text-sm font-bold text-brand-600 dark:text-brand-400 mt-1">{{ $personnel->total_updates }}</p>
                <p class="text-xs text-gray-400">updates</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
// ─── Chart Theme ─────────────────────────────────────────────────────────────
const isDark = document.documentElement.classList.contains('dark');
const textColor = isDark ? '#94a3b8' : '#64748b';
const gridColor = isDark ? '#1e293b' : '#f1f5f9';

// ─── Weekly Trend Chart ───────────────────────────────────────────────────────
const trendCtx = document.getElementById('trendChart').getContext('2d');
const trendData = @json($weeklyTrend);

new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: trendData.map(d => d.date),
        datasets: [
            {
                label: 'Done',
                data: trendData.map(d => d.done),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                fill: true,
                tension: 0.4,
            },
            {
                label: 'Pending',
                data: trendData.map(d => d.pending),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.06)',
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b',
                fill: true,
                tension: 0.4,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            x: {
                grid: { color: gridColor },
                ticks: { color: textColor, font: { size: 11 } }
            },
            y: {
                beginAtZero: true,
                grid: { color: gridColor },
                ticks: { color: textColor, font: { size: 11 }, stepSize: 1 }
            }
        }
    }
});

// ─── Category Doughnut Chart ──────────────────────────────────────────────────
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryData = @json($categoryBreakdown);
const palette = ['#6366f1','#8b5cf6','#06b6d4','#10b981','#f59e0b','#f97316','#ef4444','#ec4899','#84cc16','#64748b'];

new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(categoryData),
        datasets: [{
            data: Object.values(categoryData),
            backgroundColor: palette,
            borderWidth: 2,
            borderColor: isDark ? '#111827' : '#ffffff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.parsed} activities`
                }
            }
        },
        cutout: '65%',
    }
});
</script>
@endpush
