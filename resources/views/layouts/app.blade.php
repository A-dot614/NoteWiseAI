<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NoteWise') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=hind:400,500|inter:400,500,600|sora:300,400,600,700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-canvas text-ink-muted min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <section class="border-b border-hairline bg-surface py-10">
                <div class="container-wide">
                    {{ $header }}
                </div>
            </section>
        @endisset

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-midnight text-white">
            <div class="container-wide border-t border-midnight-line py-6">
                <p class="font-sans text-[13px] text-white/50">
                    &copy; {{ date('Y') }} NoteWise. TF-IDF summarization runs entirely in PHP.
                </p>
            </div>
        </footer>
    </body>
</html>
