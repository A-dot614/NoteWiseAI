<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title')@else NoteWise — AI Notes Summarizer @endif</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hind:400,500|inter:400,500,600|sora:300,400,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink-muted min-h-screen flex flex-col">

    {{-- Utility bar --}}
    <div class="bg-midnight border-b border-midnight-line">
        <div class="container-wide flex h-10 items-center justify-between gap-4">
            <p class="truncate font-sans text-[13px] text-white/70">
                <span class="font-semibold text-primary-light">News:</span>
                TF-IDF summarization now runs entirely in PHP — no API keys needed.
            </p>
            <div class="hidden sm:flex items-center divide-x divide-ink-muted/60 text-[13px]">
                <a href="{{ route('home') }}#summarizer" class="util-link px-3">Summarizer</a>
                @auth
                    <a href="{{ route('profile.edit') }}" class="util-link px-3">Profile</a>
                @else
                    <a href="{{ route('login') }}" class="util-link px-3">Login</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Nav bar --}}
    <header class="sticky top-0 z-40 bg-midnight border-b border-midnight-line">
        <div class="container-wide">
            <div class="flex h-20 items-center justify-between gap-6">
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg font-display text-lg font-bold text-white"
                          style="background-image: linear-gradient(220deg, #457aff 0%, #1e59ff 60%);">N</span>
                    <span class="font-display text-xl font-bold tracking-tight text-white">NoteWise</span>
                    <span class="badge badge-neutral hidden border-white/20 bg-white/10 text-white sm:inline-flex">AI</span>
                </a>

                <nav class="hidden items-center gap-8 md:flex">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Summarizer</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">Dashboard</a>
                        <a href="{{ route('history.index') }}" class="nav-link {{ request()->routeIs('history.*') ? 'nav-link-active' : '' }}">History</a>
                    @endauth
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}#summarizer" class="search-pill hidden lg:flex">
                        <svg class="h-4 w-4 text-link-sky" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                        Summarize or Ask AI
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="hidden font-display text-[15px] font-semibold text-white/80 transition hover:text-white sm:inline-flex">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign up</a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="hidden font-display text-[15px] font-semibold text-white/80 transition hover:text-white sm:inline-flex">
                            {{ Auth::user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-band btn-sm">Log out</button>
                        </form>
                    @endguest
                </div>
            </div>

            {{-- Compact mobile nav --}}
            <nav class="flex items-center gap-6 border-t border-midnight-line py-3 md:hidden">
                <a href="{{ route('home') }}" class="nav-link text-[14px]">Summarizer</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link text-[14px]">Dashboard</a>
                    <a href="{{ route('history.index') }}" class="nav-link text-[14px]">History</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-midnight text-white">
        <div class="container-wide pt-16 pb-8">
            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg font-display text-lg font-bold text-white"
                              style="background-image: linear-gradient(220deg, #457aff 0%, #1e59ff 60%);">N</span>
                        <span class="font-display text-xl font-bold tracking-tight text-white">NoteWise</span>
                    </a>
                    <p class="mt-4 max-w-sm font-sans text-[15px] leading-[1.6] text-white/60">
                        Turning long lecture notes into focused study summaries with a TF-IDF processor that runs
                        entirely in PHP.
                    </p>
                </div>

                <div>
                    <h3 class="font-display text-[13px] font-semibold uppercase tracking-[0.16em] text-lavender">Product</h3>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="{{ route('home') }}#summarizer" class="util-link">Summarizer</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="util-link">Dashboard</a></li>
                            <li><a href="{{ route('history.index') }}" class="util-link">History</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-[13px] font-semibold uppercase tracking-[0.16em] text-lavender">Account</h3>
                    <ul class="mt-4 space-y-2.5">
                        @auth
                            <li><a href="{{ route('profile.edit') }}" class="util-link">Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="util-link">Log out</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="util-link">Log in</a></li>
                            <li><a href="{{ route('register') }}" class="util-link">Create account</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="mt-14 flex flex-col gap-4 border-t border-ink-muted/60 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-sans text-[13px] text-white/50">
                    &copy; {{ date('Y') }} NoteWise. Built with Laravel + Tailwind.
                </p>
                <p class="font-sans text-[13px] text-white/50">
                    Summaries are generated locally — your notes never leave the server.
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
