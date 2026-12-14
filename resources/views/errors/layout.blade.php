<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Something went wrong') — NoteWise</title>

    <meta name="theme-color" content="#000033">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hind:400,500|inter:400,500,600|sora:300,400,600,700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="relative flex min-h-screen flex-col overflow-x-hidden bg-midnight font-sans text-white antialiased">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-[560px] glow-blue"></div>

    <header class="relative">
        <div class="container-wide flex h-20 items-center justify-between">
            <x-brand />

            <a href="{{ url('/') }}" class="link-arrow-dark text-[14px]">
                Back to NoteWise
                <span class="arrow">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </span>
            </a>
        </div>
    </header>

    <main class="relative flex flex-1 items-center py-16 sm:py-24">
        <div class="container-wide">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow text-primary-light">Error @yield('code')</p>
                <p class="display-xl mt-4 text-white/15" aria-hidden="true">@yield('code')</p>
                <h1 class="display-md mt-2 text-white">@yield('heading')</h1>
                <p class="mx-auto mt-6 max-w-xl font-sans text-[17px] leading-[1.6] text-white/70">
                    @yield('message')
                </p>

                <div class="mt-10 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                    <a href="{{ url('/') }}" class="btn btn-primary">Back to the summarizer</a>
                    @auth
                        <a href="{{ route('history.index') }}" class="btn btn-outline-dark">Your history</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-dark">Log in</a>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <footer class="relative border-t border-midnight-line">
        <div class="container-wide flex flex-col gap-2 py-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="font-sans text-[13px] text-white/50">&copy; {{ date('Y') }} NoteWise.</p>
            <p class="font-sans text-[13px] text-white/50">TF-IDF summarization runs entirely in PHP.</p>
        </div>
    </footer>
</body>
</html>
