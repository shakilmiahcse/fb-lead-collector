<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'FB Lead Collector') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="min-h-screen">
            <header class="border-b border-slate-200 bg-white/95 shadow-sm dark:border-slate-800 dark:bg-slate-950/95">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('dashboard') }}" class="text-lg font-semibold tracking-tight text-slate-900 dark:text-white">FB Lead Collector</a>

                    <nav class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 dark:hover:bg-slate-800">ড্যাশবোর্ড</a>
                            <a href="{{ route('settings') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 dark:hover:bg-slate-800">Settings</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-white transition hover:bg-slate-700">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full bg-slate-900 px-4 py-2 text-white transition hover:bg-slate-700">Login</a>
                        @endauth
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-900 shadow-sm dark:border-emerald-500/20 dark:bg-emerald-950/40 dark:text-emerald-100">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4 text-rose-900 shadow-sm dark:border-rose-500/20 dark:bg-rose-950/40 dark:text-rose-100">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </body>
</html>
