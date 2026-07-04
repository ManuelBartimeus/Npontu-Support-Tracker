<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Support Tracker') }} — @yield('title', 'Login')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full bg-gradient-to-br from-indigo-950 via-violet-900 to-indigo-800 font-sans antialiased">
    <div class="min-h-full flex">
        {{-- Left branding panel (hidden on mobile) --}}
        <div class="hidden lg:flex lg:flex-col lg:w-1/2 xl:w-3/5 relative overflow-hidden">
            {{-- Background pattern --}}
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                            <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="100" height="100" fill="url(#grid)"/>
                </svg>
            </div>

            <div class="relative z-10 flex flex-col justify-center px-16 py-20 h-full">
                {{-- Logo --}}
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center shadow-inner border border-white/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white font-bold text-lg">Support Tracker</p>
                        <p class="text-indigo-300 text-sm">Submitted by Manuel Bartimeus</p>
                    </div>
                </div>

                <h2 class="text-4xl font-extrabold text-white mb-4 leading-tight">
                    Daily Operations,<br>Always Under Control.
                </h2>
                <p class="text-indigo-200 text-lg max-w-md leading-relaxed">
                    Track every activity, monitor team performance, and generate handover reports — all from one intelligent dashboard.
                </p>

                {{-- Feature bullets --}}
                <ul class="mt-10 space-y-3">
                    @foreach(['Real-time activity status tracking', 'Shift handover dashboards & timelines', 'Automated PDF & Excel reports', 'Full audit trail & accountability'] as $feature)
                    <li class="flex items-center gap-3 text-indigo-200 text-sm">
                        <div class="w-5 h-5 rounded-full bg-emerald-400/20 border border-emerald-400/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Right form panel --}}
        <div class="flex-1 flex items-center justify-center px-6 py-12 lg:px-12 bg-white dark:bg-gray-950">
            <div class="w-full max-w-sm">
                {{-- Mobile logo --}}
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <p class="font-bold text-gray-900">Support Tracker</p>
                </div>

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
