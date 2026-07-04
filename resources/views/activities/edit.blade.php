@extends('layouts.app')
@section('title', 'Edit Activity')
@section('page-title', 'Edit Activity')
@section('page-subtitle', 'Modify activity: ' . $activity->title)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h2 class="text-sm font-bold text-gray-900 dark:text-white">Edit Activity</h2>
            <p class="text-xs text-gray-400">Changes apply immediately to daily update tracking</p>
        </div>

        <form method="POST" action="{{ route('activities.update', $activity) }}" class="p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $activity->title) }}"
                       class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent @error('title') border-red-400 @enderror">
                @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent resize-none">{{ old('description', $activity->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Category *</label>
                    <select id="category" name="category"
                            class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $activity->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Priority *</label>
                    <select id="priority" name="priority"
                            class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @foreach($priorities as $p)
                        <option value="{{ $p }}" {{ old('priority', $activity->priority) === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" id="active" name="active" value="1"
                       {{ old('active', $activity->active) ? 'checked' : '' }}
                       class="w-4 h-4 text-brand-600 border-gray-300 rounded focus:ring-brand-500">
                <div>
                    <label for="active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</label>
                    <p class="text-xs text-gray-400">Inactive activities are hidden from daily updates</p>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('activities.index') }}"
                   class="flex-1 flex items-center justify-center py-2.5 text-sm font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </a>
                <button type="submit"
                        class="flex-1 py-2.5 text-sm font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-xl transition shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
