@extends('layouts.app')
@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')
@section('page-subtitle', 'Complete change history — all user actions recorded')

@section('content')
<div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-gray-900 dark:text-white">Audit Trail</h2>
            <p class="text-xs text-gray-400">Every create, update, and delete operation is recorded here</p>
        </div>
        <span class="text-xs text-gray-400">{{ $logs->total() }} total events</span>
    </div>

    <div class="divide-y divide-gray-50 dark:divide-gray-800">
        @forelse($logs as $log)
        <div class="flex items-start gap-4 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition" x-data="{ expanded: false }">

            {{-- Action Badge --}}
            <div class="flex-shrink-0 mt-0.5">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                    {{ $log->action === 'created' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300' :
                       ($log->action === 'updated' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' :
                       'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300') }}">
                    {{ strtoupper($log->action) }}
                </span>
            </div>

            {{-- Details --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center flex-wrap gap-2">
                    <span class="text-xs font-bold text-gray-800 dark:text-gray-200">{{ $log->user->name ?? 'System' }}</span>
                    <span class="text-xs text-gray-400">{{ strtolower($log->action) }}</span>
                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $log->model_type }} #{{ $log->model_id }}</span>
                </div>
                <p class="text-xs text-gray-400 mt-0.5">{{ $log->ip_address }} · {{ $log->created_at->format('M j, Y H:i:s') }} · {{ $log->created_at->diffForHumans() }}</p>

                {{-- Expandable diff --}}
                @if($log->old_values || $log->new_values)
                <button @click="expanded = !expanded" class="text-xs text-brand-500 hover:text-brand-600 mt-1.5 flex items-center gap-1">
                    <svg class="w-3 h-3 transition-transform" :class="expanded ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span x-text="expanded ? 'Hide details' : 'Show details'"></span>
                </button>
                <div x-show="expanded" x-cloak class="mt-2 grid grid-cols-2 gap-3 text-xs">
                    @if($log->old_values)
                    <div class="p-2.5 bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-900/30 rounded-lg">
                        <p class="font-semibold text-red-600 dark:text-red-400 mb-1">Before</p>
                        <pre class="text-gray-600 dark:text-gray-400 whitespace-pre-wrap break-all text-xs">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    @endif
                    @if($log->new_values)
                    <div class="p-2.5 bg-emerald-50 dark:bg-emerald-900/10 border border-emerald-100 dark:border-emerald-900/30 rounded-lg">
                        <p class="font-semibold text-emerald-600 dark:text-emerald-400 mb-1">After</p>
                        <pre class="text-gray-600 dark:text-gray-400 whitespace-pre-wrap break-all text-xs">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    @endif
                </div>
                @endif
            </div>

            {{-- Time --}}
            <div class="flex-shrink-0 text-right hidden sm:block">
                <p class="text-xs font-medium text-gray-500">{{ $log->created_at->format('H:i:s') }}</p>
                <p class="text-xs text-gray-400">{{ $log->created_at->format('M j') }}</p>
            </div>
        </div>
        @empty
        <div class="text-center py-16">
            <svg class="w-12 h-12 text-gray-200 dark:text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            <p class="text-sm text-gray-400">No audit events recorded yet.</p>
        </div>
        @endforelse
    </div>

    @if($logs->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
