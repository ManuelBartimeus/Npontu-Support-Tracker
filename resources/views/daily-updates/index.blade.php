@extends('layouts.app')

@section('title', 'Daily Updates')
@section('page-title', 'Daily Updates')
@section('page-subtitle', "Log today's activity status — " . today()->format('l, F j, Y'))

@section('content')

{{-- Validation errors --}}
@if($errors->any())
<div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
    <p class="text-sm font-semibold text-red-700 dark:text-red-300 mb-1">Please fix the following errors:</p>
    <ul class="list-disc pl-5 space-y-0.5">
        @foreach($errors->all() as $error)
        <li class="text-xs text-red-600 dark:text-red-400">{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Update Modal --}}
<div x-data="{
    open: false,
    mode: 'create',
    activityId: null,
    activityTitle: '',
    updateId: null,
    status: '',
    remark: '',
    openCreate(id, title) {
        this.mode = 'create';
        this.activityId = id;
        this.activityTitle = title;
        this.updateId = null;
        this.status = '';
        this.remark = '';
        this.open = true;
    },
    openEdit(id, title, updateId, currentStatus, currentRemark) {
        this.mode = 'edit';
        this.activityId = id;
        this.activityTitle = title;
        this.updateId = updateId;
        this.status = currentStatus;
        this.remark = currentRemark;
        this.open = true;
    }
}" @keydown.escape.window="open = false">

    {{-- Modal Backdrop --}}
    <div x-show="open" x-cloak @click="open = false"
         class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    {{-- Modal Panel --}}
    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        <div @click.stop class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md border border-gray-200 dark:border-gray-800">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white" x-text="mode === 'create' ? 'Log Activity Update' : 'Edit Update'"></h3>
                    <p class="text-xs text-gray-400 truncate" x-text="activityTitle"></p>
                </div>
                <button @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Create Form --}}
            <form x-show="mode === 'create'" method="POST" action="{{ route('daily-updates.store') }}" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="activity_id" :value="activityId">
                <input type="hidden" name="update_date" value="{{ today()->toDateString() }}">

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="done" x-model="status" class="peer sr-only">
                            <div class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 transition">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300 peer-checked:text-emerald-700">Done</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="pending" x-model="status" class="peer sr-only">
                            <div class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 peer-checked:border-amber-500 peer-checked:bg-amber-50 dark:peer-checked:bg-amber-900/20 transition">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Pending</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Remark --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Remark *</label>
                    <textarea
                        name="remark" rows="4" x-model="remark"
                        placeholder="Describe what was done or why it's pending..."
                        class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent resize-none transition"
                    ></textarea>
                    <p class="text-xs text-gray-400 mt-1" x-text="remark.length + ' / 1000 characters'"></p>
                </div>

                {{-- Personnel Info (read-only) --}}
                <div class="p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1 font-medium">Recorded As</p>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-800 dark:text-gray-200">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400">{{ auth()->user()->department }} · {{ now()->format('M j, Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button" @click="open = false"
                            class="flex-1 py-2.5 px-4 text-sm font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="flex-1 py-2.5 px-4 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-xl transition shadow-sm">
                        Save Update
                    </button>
                </div>
            </form>

            {{-- Edit Form --}}
            <form x-show="mode === 'edit'" x-cloak method="POST" :action="'/daily-updates/' + updateId" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="activity_id" :value="activityId">
                <input type="hidden" name="update_date" value="{{ today()->toDateString() }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="done" x-model="status" class="peer sr-only">
                            <div class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 transition">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Done</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="status" value="pending" x-model="status" class="peer sr-only">
                            <div class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 peer-checked:border-amber-500 peer-checked:bg-amber-50 dark:peer-checked:bg-amber-900/20 transition">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Pending</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Remark *</label>
                    <textarea name="remark" rows="4" x-model="remark"
                              class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent resize-none transition"></textarea>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button" @click="open = false" class="flex-1 py-2.5 px-4 text-sm font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 rounded-xl hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" class="flex-1 py-2.5 px-4 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition shadow-sm">Update Record</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════ ACTIVITIES LIST ═══════════════════ --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-gray-900 dark:text-white">Today's Activities</h2>
                <p class="text-xs text-gray-400">{{ $activities->count() }} total · Click an activity to log your update</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5 text-emerald-600"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Done</span>
                <span class="flex items-center gap-1.5 text-amber-500"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Pending</span>
                <span class="flex items-center gap-1.5 text-gray-400"><span class="w-2 h-2 rounded-full bg-gray-300"></span>No Update</span>
            </div>
        </div>

        {{-- Group by Category --}}
        @php $grouped = $activities->groupBy('category'); @endphp

        <div class="divide-y divide-gray-50 dark:divide-gray-800">
            @foreach($grouped as $category => $categoryActivities)
            <div>
                <div class="px-6 py-2.5 bg-gray-50 dark:bg-gray-800/50">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $category }}</p>
                </div>

                @foreach($categoryActivities as $activity)
                @php $myUpdate = $activity->myTodayUpdate; @endphp
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition group">

                    {{-- Status Indicator --}}
                    <div class="flex-shrink-0">
                        @if($myUpdate)
                            @if($myUpdate->isDone())
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            @else
                            <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            @endif
                        @else
                        <div class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                            </svg>
                        </div>
                        @endif
                    </div>

                    {{-- Activity Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $activity->title }}</p>
                            <span class="text-xs px-2 py-0.5 rounded-full border {{ $activity->getPriorityColorClass() }}">{{ $activity->getPriorityLabel() }}</span>
                        </div>
                        @if($myUpdate)
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">{{ $myUpdate->remark }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Updated at {{ $myUpdate->created_at->format('H:i') }}</p>
                        @else
                        <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($activity->description, 80) }}</p>
                        @endif
                    </div>

                    {{-- Other updates count --}}
                    @php $otherUpdates = $activity->dailyUpdates->where('updated_by', '!=', auth()->id()); @endphp
                    @if($otherUpdates->count() > 0)
                    <div class="hidden sm:flex items-center gap-1 text-xs text-gray-400 flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $otherUpdates->count() }} other{{ $otherUpdates->count() > 1 ? 's' : '' }}
                    </div>
                    @endif

                    {{-- Action Button --}}
                    <div class="flex-shrink-0">
                        @if($myUpdate)
                        <button
                            @click="openEdit({{ $activity->id }}, '{{ addslashes($activity->title) }}', {{ $myUpdate->id }}, '{{ $myUpdate->status }}', '{{ addslashes($myUpdate->remark) }}')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-lg transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </button>
                        @else
                        <button
                            @click="openCreate({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg transition shadow-sm shadow-brand-500/20">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Log Update
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>

        @if($activities->isEmpty())
        <div class="text-center py-16">
            <svg class="w-12 h-12 text-gray-200 dark:text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-gray-400 text-sm">No active activities found.</p>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('activities.create') }}" class="inline-flex items-center gap-1.5 mt-3 text-sm text-brand-500 hover:text-brand-600 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create first activity
            </a>
            @endif
        </div>
        @endif
    </div>

</div>
@endsection
