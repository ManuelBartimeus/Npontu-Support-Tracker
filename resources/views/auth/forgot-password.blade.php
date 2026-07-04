@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('content')
<div>
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Forgot password?</h2>
    <p class="text-gray-500 text-sm mb-6">Enter your email and we'll send you a reset link.</p>

    @if(session('status'))
    <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-700 text-sm">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl bg-gray-50 text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition">Send Reset Link</button>
    </form>
    <a href="{{ route('login') }}" class="block text-center mt-4 text-xs text-indigo-600 hover:text-indigo-700">← Back to login</a>
</div>
@endsection
