@extends('layouts.notewise')

@section('title', 'NoteWise — AI Notes Summarizer')

@section('content')
    <script>
        window.routeSummarize = "{{ route('summarize') }}";
        window.routeSummariesDownload = function (id, format) {
            return "{{ route('summaries.download', ['summary' => 0, 'format' => 'format']) }}".replace('/0/', '/' + id + '/').replace('format', format);
        };
        window.routeDownloadGuest = "{{ route('download.guest') }}";
        window.notewiseCsrfToken = "{{ csrf_token() }}";
    </script>

    <!-- Landing hero -->
    <section class="relative overflow-hidden bg-midnight">
        <div class="pointer-events-none absolute inset-0 glow-blue opacity-90"></div>
        <div class="container-wide relative py-24 text-center md:py-[112px]">
            <p class="eyebrow text-primary-light">AI-powered study aid</p>
            <h1 class="display-xl mx-auto mt-5 max-w-4xl text-white">
                Summarize your study notes <span class="text-link-sky">in seconds</span>
            </h1>
            <p class="mx-auto mt-7 max-w-2xl font-sans text-[17px] leading-[1.6] text-white/70 sm:text-[19px]">
                Paste lecture notes, textbook chapters or research excerpts. NoteWise runs a custom TF-IDF
                processor entirely in PHP to pull out the most important sentences and keywords — no API keys,
                no Python, no waiting.
            </p>

            <div class="mt-10 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                <a href="#summarizer" class="btn btn-primary">Start summarizing</a>
                <button type="button" onclick="return loadExample()" class="btn btn-white">Try example</button>
            </div>

            @auth
                <div class="mt-8">
                    <a href="{{ route('history.index') }}" class="link-arrow-dark">
                        View your history
                        <span class="arrow">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </span>
                    </a>
                </div>
            @endauth

            <p class="mt-9 font-display text-[11px] font-bold uppercase tracking-[0.2em] text-lavender">
                TF-IDF &middot; Runs in PHP &middot; No API keys
            </p>
        </div>
    </section>

    <!-- Feature band -->
    <section class="band bg-canvas">
        <div class="container-wide">
            <div class="grid items-end gap-6 md:grid-cols-2">
                <div>
                    <p class="eyebrow text-primary-deep">Why NoteWise</p>
                    <h2 class="heading-md mt-3 max-w-lg text-ink-heading">Built for the way you actually study</h2>
                </div>
                <p class="body-lg max-w-xl text-ink-muted md:justify-self-end">
                    Fast, private summarization that keeps your notes on your server and your attention on the
                    material that matters.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="card card-lifted p-6">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-lg border border-hairline bg-frost text-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-[21px] font-semibold leading-[1.33] bg-gradient-to-r from-[#2563eb] to-[#b75aff] bg-clip-text text-transparent">
                        Instant summaries
                    </h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Choose Short (~20%), Medium (~35%) or Long (~50%) and get key sentences back in their
                        original order.
                    </p>
                </div>

                <div class="card p-6">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-lg border border-hairline bg-frost text-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-[21px] font-semibold leading-[1.33] text-accent-blue">Keyword extraction</h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Top terms scored by TF-IDF, including common bigrams like &ldquo;machine learning&rdquo;.
                    </p>
                </div>

                <div class="card p-6">
                    <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-lg border border-hairline bg-frost text-primary">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </div>
                    <h3 class="font-display text-[21px] font-semibold leading-[1.33] text-accent-blue">Save &amp; download</h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Log in to keep a history, then download results as .txt, .md or PDF.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="band bg-surface">
        <div class="container-wide grid items-center gap-14 lg:grid-cols-2">
            <div>
                <p class="eyebrow text-primary-deep">How it works</p>
                <h2 class="heading-md mt-3 text-ink-heading">From paste to study-ready in five steps</h2>
                <p class="body-lg mt-4 max-w-lg text-ink-muted">
                    Every summary is produced by a deterministic pipeline you can inspect, with no external
                    services in the loop.
                </p>

                <ol class="mt-8 space-y-4">
                    @foreach ([
                        'Paste your notes into the textarea (minimum 50 words).',
                        'The text is cleaned, split into sentences, and tokenized (unicode-safe).',
                        'A TF-IDF model scores each sentence against the whole note.',
                        'The top sentences are kept in their original order, with keywords extracted.',
                        'Copy, download (.txt / .md / PDF), or save to your history.',
                    ] as $i => $step)
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-primary text-primary">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span class="font-sans text-[15px] leading-[1.6] text-ink-muted">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>

                <a href="#summarizer" class="btn btn-primary mt-9">Start summarizing</a>
            </div>

            <div class="panel-dark relative overflow-hidden p-8 sm:p-10">
                <div class="pointer-events-none absolute inset-0 glow-blue-side"></div>
                <div class="relative">
                    <p class="eyebrow text-primary-light">At a glance</p>
                    <h3 class="mt-3 font-display text-[28px] font-bold leading-[1.2] tracking-[-0.5px] text-white">
                        Compression you control
                    </h3>
                    <p class="mt-3 font-sans text-[15px] leading-[1.6] text-white/60">
                        Pick a length and NoteWise keeps the highest-scoring sentences — the structure of your notes
                        stays intact.
                    </p>

                    <div class="mt-8 space-y-3">
                        <div class="flex items-center justify-between rounded-[4px] border border-midnight-line bg-white/[0.04] px-4 py-3">
                            <span class="font-display text-[15px] font-semibold text-white">Short</span>
                            <span class="font-display text-[13px] font-bold text-lime">~20% kept</span>
                        </div>
                        <div class="flex items-center justify-between rounded-[4px] border border-panel-border bg-white/[0.06] px-4 py-3">
                            <span class="font-display text-[15px] font-semibold text-white">Medium</span>
                            <span class="font-display text-[13px] font-bold text-lime">~35% kept</span>
                        </div>
                        <div class="flex items-center justify-between rounded-[4px] border border-midnight-line bg-white/[0.04] px-4 py-3">
                            <span class="font-display text-[15px] font-semibold text-white">Long</span>
                            <span class="font-display text-[13px] font-bold text-lime">~50% kept</span>
                        </div>
                    </div>

                    <p class="mt-8 border-t border-midnight-line pt-5 font-sans text-[13px] leading-[1.6] text-white/50">
                        Results are saved to your history when you are logged in.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Summarizer -->
    <section id="summarizer" class="band bg-canvas scroll-mt-24 border-t border-hairline">
        <div class="container-wide">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow text-primary-deep">Summarizer</p>
                <h2 class="heading-md mt-3 text-ink-heading">Turn long notes into key sentences</h2>
                <p class="body-lg mt-4 text-ink-muted">
                    Drop in your material, choose a length and a mode, then summarize.
                </p>
            </div>

            <div class="mt-12">
                @include('summarizer._summarizer', [
                    'result' => $result,
                    'sourceText' => $sourceText,
                    'exampleText' => $exampleText ?? null,
                ])
            </div>
        </div>
    </section>

    <!-- Roadmap -->
    <section class="band relative overflow-hidden bg-midnight">
        <div class="pointer-events-none absolute inset-0 glow-blue-side"></div>
        <div class="container-wide relative">
            <div class="grid items-end gap-6 md:grid-cols-2">
                <div>
                    <p class="eyebrow text-primary-light">Roadmap</p>
                    <h2 class="heading-md mt-3 max-w-lg text-white">Coming next, built on swappable contracts</h2>
                </div>
                <p class="body-lg max-w-xl text-white/60 md:justify-self-end">
                    The summarizer sits behind interfaces, so new inputs and study formats slot in without
                    rewriting the core.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="panel-dark p-6">
                    <p class="font-display text-[10px] font-bold uppercase tracking-[0.88px] text-lavender">Input</p>
                    <h3 class="mt-3 font-display text-[21px] font-bold text-white">PDF upload</h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-white/60">
                        DocumentExtractorInterface placeholder.
                    </p>
                </div>
                <div class="panel-dark p-6">
                    <p class="font-display text-[10px] font-bold uppercase tracking-[0.88px] text-lavender">Language</p>
                    <h3 class="mt-3 font-display text-[21px] font-bold text-white">Urdu support</h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-white/60">
                        ur.php stopwords with RTL-ready styles.
                    </p>
                </div>
                <div class="panel-dark p-6">
                    <p class="font-display text-[10px] font-bold uppercase tracking-[0.88px] text-lavender">Study</p>
                    <h3 class="mt-3 font-display text-[21px] font-bold text-white">MCQs &amp; flashcards</h3>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-white/60">
                        Interface stubs ready for implementation.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="relative overflow-hidden border-t border-midnight-line bg-midnight">
        <div class="pointer-events-none absolute inset-0 glow-blue"></div>
        <div class="container-wide relative band text-center">
            <h2 class="heading-md mx-auto max-w-3xl text-white">
                Harness focused, private summarization for every set of notes
            </h2>
            <div class="mt-9 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                <a href="#summarizer" class="btn btn-primary">Start summarizing</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-dark">Create an account</a>
                @else
                    <a href="{{ route('history.index') }}" class="btn btn-outline-dark">View your history</a>
                @endguest
            </div>
        </div>
    </section>
@endsection
