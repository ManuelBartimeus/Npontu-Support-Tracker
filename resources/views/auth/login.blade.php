@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Welcome back</h2>
    <p class="text-gray-500 text-sm mb-8">Sign in to your Support Tracker account</p>

    {{-- Session Status --}}
    @if(session('status'))
    <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-700 text-sm">
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                Email address
            </label>
            <input
                type="email" id="email" name="email"
                value="{{ old('email') }}"
                required autofocus autocomplete="email"
                placeholder="admin@example.com"
                class="w-full px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('email') border-red-400 @enderror"
            >
            @error('email')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-indigo-600 hover:text-indigo-700">Forgot password?</a>
                @endif
            </div>
            <input
                type="password" id="password" name="password"
                required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('password') border-red-400 @enderror"
            >
            @error('password')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center">
            <input type="checkbox" id="remember_me" name="remember"
                   class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
            <label for="remember_me" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Keep me signed in</label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition shadow-lg shadow-indigo-500/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 mt-2">
            Sign In to Dashboard
        </button>
    </form>

    {{-- Demo credentials --}}
    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800">
        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Demo Credentials</p>
        <div class="space-y-1 text-xs text-gray-600 dark:text-gray-400">
            <div class="flex justify-between">
                <span class="font-medium">Admin:</span>
                <span class="font-mono">admin@example.com / password</span>
            </div>
            <div class="flex justify-between">
                <span class="font-medium">Support:</span>
                <span class="font-mono">support1@example.com / password</span>
            </div>
        </div>
    </div>
</div>
@endsection
