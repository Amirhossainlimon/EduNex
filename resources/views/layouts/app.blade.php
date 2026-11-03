<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3730A3">
    <title>@yield('title', 'EduNex') - EduNex</title>
    <link rel="icon" type="image/png" href="{{ asset('images/edunex-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
            --edunex-indigo: #3730A3;
            --edunex-lavender: #EEF2FF;
            --edunex-white: #FFFFFF;
        }

        #edunex-splash {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
            background: linear-gradient(145deg, #312E81, #4338CA 60%, #6366F1);
            color: white;
            opacity: 1;
            visibility: visible;
            transition: opacity .45s ease, visibility .45s ease;
        }

        #edunex-splash.splash-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        #edunex-splash img {
            width: 132px;
            height: 132px;
            object-fit: contain;
            border-radius: 28px;
            background: white;
            padding: 12px;
            box-shadow: 0 18px 55px rgba(15, 23, 42, .25);
            animation: edunex-logo-in .7s ease both;
        }

        #edunex-splash .splash-name {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        #edunex-splash .splash-tagline {
            margin-top: -12px;
            color: #E0E7FF;
            font-size: 14px;
            text-align: center;
            padding: 0 20px;
        }

        #edunex-splash .splash-loader {
            width: 42px;
            height: 4px;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255,255,255,.25);
            margin-top: 8px;
        }

        #edunex-splash .splash-loader::after {
            content: "";
            display: block;
            width: 50%;
            height: 100%;
            border-radius: inherit;
            background: white;
            animation: edunex-loading .9s ease-in-out infinite alternate;
        }

        @keyframes edunex-logo-in {
            from { opacity: 0; transform: translateY(12px) scale(.94); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes edunex-loading {
            from { transform: translateX(0); }
            to { transform: translateX(100%); }
        }

        @media (prefers-reduced-motion: reduce) {
            #edunex-splash, #edunex-splash img {
                animation: none;
                transition: none;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    <div id="edunex-splash" role="status" aria-label="Loading EduNex">
        <img src="{{ asset('images/edunex-logo.png') }}" alt="EduNex logo">
        <div class="splash-name">EduNex</div>
        <p class="splash-tagline">Smart companion for academic success</p>
        <div class="splash-loader" aria-hidden="true"></div>
    </div>

    <script>
        (function () {
            const splash = document.getElementById('edunex-splash');
            const storageKey = 'edunex-splash-seen';

            try {
                if (sessionStorage.getItem(storageKey) === 'yes') {
                    splash.remove();
                    return;
                }

                sessionStorage.setItem(storageKey, 'yes');
            } catch (error) {
                // Splash still works if browser storage is unavailable.
            }

            window.addEventListener('load', function () {
                window.setTimeout(function () {
                    splash.classList.add('splash-hidden');
                    window.setTimeout(function () {
                        splash.remove();
                    }, 500);
                }, 1200);
            });
        })();
    </script>

    <header class="sticky top-0 z-30 border-b border-indigo-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="flex min-w-0 items-center gap-3"
               aria-label="EduNex home">
                <img src="{{ asset('images/edunex-logo.png') }}"
                     alt="EduNex"
                     class="h-11 w-11 shrink-0 rounded-xl object-contain">
                <span class="min-w-0">
                    <span class="block text-lg font-extrabold tracking-tight text-indigo-950">EduNex</span>
                    <span class="hidden text-xs text-slate-500 sm:block">Smart companion for academic success</span>
                </span>
            </a>

            @auth
                <div class="flex items-center gap-3">
                    <span class="hidden max-w-32 truncate text-sm font-semibold text-slate-700 sm:block">
                        {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="rounded-xl border border-indigo-100 px-3 py-2 text-sm font-semibold hover:bg-indigo-50">
                            Log out
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-indigo-50">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800">
                        Create account
                    </a>
                </div>
            @endauth
        </div>

        @auth
            <nav class="flex gap-4 overflow-x-auto border-t border-indigo-50 px-4 py-2 text-sm font-medium text-slate-600 md:hidden"
                 aria-label="Mobile navigation">
                <a class="whitespace-nowrap hover:text-indigo-700" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="whitespace-nowrap hover:text-indigo-700" href="{{ route('tasks.index') }}">Tasks</a>
                <a class="whitespace-nowrap hover:text-indigo-700" href="{{ route('exams.index') }}">Exams</a>
                <a class="whitespace-nowrap hover:text-indigo-700" href="{{ route('study-sessions.index') }}">Study log</a>
            </nav>
        @endauth
    </header>

    <main class="mx-auto min-h-[calc(100vh-140px)] max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div role="status" class="mb-5 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="mb-1 font-semibold">Please check the form:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @auth
            <div class="flex items-start gap-8">
                <aside class="sticky top-28 hidden w-56 shrink-0 lg:block" aria-label="Sidebar navigation">
                    <div class="rounded-2xl border border-indigo-100 bg-white p-3 shadow-sm">
                        <p class="px-3 pb-3 pt-2 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">
                            Your workspace
                        </p>
                        <nav class="space-y-1 text-sm font-semibold" aria-label="Sidebar">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('tasks.index') }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('tasks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                Tasks
                            </a>
                            <a href="{{ route('exams.index') }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('exams.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                Exams
                            </a>
                            <a href="{{ route('study-sessions.index') }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('study-sessions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                Study log
                            </a>
                        </nav>
                        <div class="mt-4 border-t border-indigo-50 px-3 pb-2 pt-4">
                            <p class="text-xs leading-5 text-slate-500">Progress comes from small, consistent steps.</p>
                            <a href="{{ route('tasks.create') }}"
                               class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-indigo-700 px-3 py-2.5 text-xs font-bold text-white hover:bg-indigo-800">
                                + Add a task
                            </a>
                        </div>
                    </div>
                </aside>

                <section class="min-w-0 flex-1">
                    @yield('content')
                </section>
            </div>
        @else
            @yield('content')
        @endauth
    </main>

    <footer class="border-t border-indigo-100 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <p>&copy; {{ now()->year }} EduNex - Plan with purpose. Study with focus.</p>
            <p>Your tasks, exams, and study history stay private to your account.</p>
        </div>
    </footer>
</body>
</html>
