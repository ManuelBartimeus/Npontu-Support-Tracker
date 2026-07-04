@extends('layouts.app')

@section('title', 'Handover Dashboard')
@section('page-title', 'Handover Dashboard')
@section('page-subtitle', 'Shift handover view for ' . $selectedDate->format('l, F j, Y'))

@section('content')

{{-- ═══════════════════ DATE FILTER BAR ═══════════════════ --}}
<form method="GET" action="{{ route('handover.index') }}"
      x-data="{ dateFilter: '{{ $dateFilter }}', customDate: '{{ $customDate }}' }"
      class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-4 mb-5 flex flex-wrap items-center gap-3">

    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mr-1">View Date:</p>

    <div class="flex flex-wrap gap-2">
        @foreach(['today' => 'Today', 'yesterday' => 'Yesterday'] as $val => $label)
        <label class="cursor-pointer">
            <input type="radio" name="date_filter" value="{{ $val }}" x-model="dateFilter" class="sr-only">
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border transition"
                  :class="dateFilter === '{{ $val }}' ? 'bg-brand-500 border-brand-500 text-white' : 'bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-brand-300'">
                {{ $label }}
            </span>
        </label>
        @endforeach

        <label class="cursor-pointer">
            <input type="radio" name="date_filter" value="custom" x-model="dateFilter" class="sr-only">
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium border transition"
                  :class="dateFilter === 'custom' ? 'bg-brand-500 border-brand-500 text-white' : 'bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-brand-300'">
                Custom Date
            </span>
        </label>
    </div>

    <div x-show="dateFilter === 'custom'" x-cloak class="flex items-center gap-2">
        <input type="date" name="custom_date" x-model="customDate" max="{{ today()->toDateString() }}"
               class="px-3 py-1.5 text-xs bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="flex gap-2 ml-auto">
        <button type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h4l2 2h10a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg>
            Apply Filter
        </button>
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 text-xs font-semibold rounded-lg transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print Handover
        </button>
    </div>
</form>

{{-- ═══════════════════ SUMMARY CARDS ═══════════════════ --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
    <div class="bg-white dark:bg-gray-900 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-800">
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1 font-medium">Total Activities</p>
        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $total }}</p>
    </div>
    <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 shadow-sm border border-emerald-100 dark:border-emerald-800/30">
        <p class="text-xs text-emerald-600 dark:text-emerald-400 mb-1 font-medium">Done</p>
        <p class="text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $done }}</p>
    </div>
    <div class="bg-amber-50 dark:bg-amber-900/20 rounded-xl p-4 shadow-sm border border-amber-100 dark:border-amber-800/30">
        <p class="text-xs text-amber-600 dark:text-amber-400 mb-1 font-medium">Pending</p>
        <p class="text-2xl font-bold text-amber-700 dark:text-amber-300">{{ $pending }}</p>
    </div>
    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700">
        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1 font-medium">No Update</p>
        <p class="text-2xl font-bold text-gray-700 dark:text-gray-300">{{ $noUpdate }}</p>
    </div>
</div>

{{-- ═══════════════════ COMPLETION PROGRESS ═══════════════════ --}}
<div class="bg-white dark:bg-gray-900 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-gray-800 mb-5">
    <div class="flex items-center justify-between mb-2">
        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Overall Completion</span>
        <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $completionRate }}%</span>
    </div>
    <div class="h-2.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
        <div class="h-full rounded-full transition-all duration-700
            {{ $completionRate >= 80 ? 'bg-emerald-500' : ($completionRate >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
             style="width: {{ $completionRate }}%">
        </div>
    </div>
    <div class="flex justify-between text-xs text-gray-400 mt-1.5">
        <span>{{ $done }} done</span>
        <span>{{ $pending }} pending</span>
        <span>{{ $noUpdate }} not started</span>
    </div>
</div>

{{-- ═══════════════════ TABS: ACTIVITY LIST | TIMELINE ═══════════════════ --}}
<div x-data="{ activeTab: 'list' }">

    {{-- Tab Buttons --}}
    <div class="flex gap-1 p-1 bg-gray-100 dark:bg-gray-800 rounded-xl mb-4 w-fit">
        <button @click="activeTab = 'list'"
                :class="activeTab === 'list' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-400'"
                class="px-4 py-2 text-xs font-semibold rounded-lg transition">
            Activity Status List
        </button>
        <button @click="activeTab = 'timeline'"
                :class="activeTab === 'timeline' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 dark:text-gray-400'"
                class="px-4 py-2 text-xs font-semibold rounded-lg transition">
            Timeline View
        </button>
    </div>

    {{-- ─── TAB: Activity Status List ──────────────────────────────────────────── --}}
    <div x-show="activeTab === 'list'" class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white">
                Activity Status — {{ $selectedDate->format('D, M j, Y') }}
            </h3>
            <p class="text-xs text-gray-400">All active activities and their latest recorded status</p>
        </div>

        <div class="divide-y divide-gray-50 dark:divide-gray-800">
            @forelse($activities as $activity)
            @php $update = $activity->latestUpdate; @endphp
            <div class="flex items-start gap-4 px-6 py-4 {{ is_null($update) ? '' : ($update->isDone() ? 'border-l-4 border-l-emerald-400' : 'border-l-4 border-l-amber-400') }}">

                {{-- Status Badge --}}
                <div class="flex-shrink-0 pt-0.5">
                    @if($update)
                        @if($update->isDone())
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-full border border-emerald-200 dark:border-emerald-800">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Done
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 text-xs font-semibold rounded-full border border-amber-200 dark:border-amber-800">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Pending
                        </span>
                        @endif
                    @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 text-xs font-semibold rounded-full border border-gray-200 dark:border-gray-700">
                        <span class="w-3 h-3 flex items-center justify-center">—</span>
                        No Update
                    </span>
                    @endif
                </div>

                {{-- Activity Details --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-0.5">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $activity->title }}</p>
                        <span class="text-xs text-gray-400">{{ $activity->category }}</span>
                        <span class="text-xs px-1.5 py-0.5 rounded border {{ $activity->getPriorityColorClass() }}">{{ $activity->getPriorityLabel() }}</span>
                    </div>
                    @if($update)
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $update->remark }}</p>
                    @else
                    <p class="text-xs text-gray-400 italic">No update recorded for this date.</p>
                    @endif
                </div>

                {{-- Personnel & Time --}}
                @if($update)
                <div class="flex-shrink-0 text-right hidden sm:block">
                    <div class="flex items-center gap-2 justify-end mb-0.5">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($update->updater->name ?? 'U', 0, 2)) }}
                        </div>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $update->updater->name ?? '—' }}</span>
                    </div>
                    <p class="text-xs text-gray-400">{{ $update->updater->department ?? '' }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $update->created_at->format('H:i') }}</p>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-12">
                <p class="text-sm text-gray-400">No activities found.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ─── TAB: Timeline View ─────────────────────────────────────────────────── --}}
    <div x-show="activeTab === 'timeline'" x-cloak class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-6">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">
            Activity Timeline — {{ $selectedDate->format('D, M j, Y') }}
        </h3>

        @if($timeline->isNotEmpty())
        <div class="relative">
            {{-- Vertical line --}}
            <div class="absolute left-6 top-3 bottom-3 w-px bg-gradient-to-b from-indigo-300 to-violet-300 dark:from-indigo-800 dark:to-violet-800"></div>

            <div class="space-y-4">
                @foreach($timeline as $update)
                <div class="flex items-start gap-4 relative">
                    {{-- Timeline dot --}}
                    <div class="w-12 h-12 rounded-full flex-shrink-0 flex items-center justify-center shadow-sm border-2 border-white dark:border-gray-900 z-10
                        {{ $update->isDone() ? 'bg-emerald-500' : 'bg-amber-400' }}">
                        <span class="text-white text-xs font-bold">{{ $update->created_at->format('H:i') }}</span>
                    </div>

                    {{-- Card --}}
                    <div class="flex-1 bg-gray-50 dark:bg-gray-800 rounded-xl p-4 border border-gray-100 dark:border-gray-700 ml-2">
                        <div class="flex items-start justify-between gap-2 flex-wrap">
                            <div class="flex items-center gap-2 flex-wrap">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($update->updater->name ?? 'U', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-900 dark:text-white">{{ $update->updater->name ?? '—' }}</p>
                                    <p class="text-xs text-gray-400">{{ $update->updater->department ?? '' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full border
                                {{ $update->isDone() ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800' }}">
                                {{ $update->getStatusLabel() }}
                            </span>
                        </div>
                        <div class="mt-2 ml-9">
                            <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $update->activity->title ?? '—' }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 leading-relaxed">{{ $update->remark }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="text-center py-12">
            <svg class="w-12 h-12 text-gray-200 dark:text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-gray-400">No updates recorded for {{ $selectedDate->format('M j, Y') }}</p>
        </div>
        @endif
    </div>

</div>

@endsection
