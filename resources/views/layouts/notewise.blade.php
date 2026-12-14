<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title')@else NoteWise — AI Notes Summarizer @endif</title>

    <meta name="theme-color" content="#000033">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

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
                <x-brand badge />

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
    <x-site-footer />

    @stack('scripts')
</body>
</html>
