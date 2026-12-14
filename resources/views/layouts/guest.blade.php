<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@if(request()->routeIs('login')) Log in @elseif(request()->routeIs('register')) Create account @elseif(request()->routeIs('password.*')) Reset password @else Account @endif — NoteWise</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=hind:400,500|inter:400,500,600|sora:300,400,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-midnight text-white min-h-screen flex flex-col relative overflow-x-hidden">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-[520px] glow-blue"></div>

    <header class="relative">
        <div class="container-wide flex h-20 items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg font-display text-lg font-bold text-white"
                      style="background-image: linear-gradient(220deg, #457aff 0%, #1e59ff 60%);">N</span>
                <span class="font-display text-xl font-bold tracking-tight text-white">NoteWise</span>
            </a>
            <a href="{{ route('home') }}" class="link-arrow-dark text-[14px]">
                Back to summarizer
                <span class="arrow">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </span>
            </a>
        </div>
    </header>

    <main class="relative flex-1 flex items-center py-14 sm:py-20">
        <div class="container-wide">
            <div class="mx-auto w-full max-w-[460px]">
                <div class="mb-8 text-center">
                    <p class="eyebrow text-primary-light">NoteWise account</p>
                    <p class="mt-3 font-sans text-[15px] leading-[1.6] text-white/60">
                        Save your summaries, keep a history and download results at any time.
                    </p>
                </div>

                <div class="card p-7 sm:p-9 text-ink">
                    {{ $slot }}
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
