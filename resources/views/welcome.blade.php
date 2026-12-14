@extends('layouts.notewise')

@section('title', 'NoteWise — AI Notes Summarizer')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-midnight">
        <div class="pointer-events-none absolute inset-0 glow-blue opacity-90"></div>
        <div class="container-wide relative py-24 text-center md:py-[112px]">
            <p class="eyebrow text-primary-light">AI-powered study aid</p>
            <h1 class="display-xl mx-auto mt-5 max-w-4xl text-white">
                Find the signal in every set of notes<span class="text-link-sky">.</span>
            </h1>
            <p class="mx-auto mt-7 max-w-2xl font-sans text-[17px] leading-[1.6] text-white/70 sm:text-[19px]">
                NoteWise scores every sentence with TF-IDF, keeps the ones that matter and
                returns them in their original order &mdash; privately, on your own server.
            </p>

            <div class="mt-10 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('home') }}" class="btn btn-primary">Open the summarizer</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-white">Create an account</a>
                @else
                    <a href="{{ route('history.index') }}" class="btn btn-white">View your history</a>
                @endguest
            </div>
        </div>
    </section>

    {{-- Capabilities --}}
    <section class="band bg-canvas">
        <div class="container-wide">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow text-primary-deep">What it does</p>
                <h2 class="heading-md mt-3 text-ink-heading">Built around the way you revise</h2>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="card card-lifted p-6">
                    <p class="text-gradient-title font-display text-[21px] font-semibold leading-[1.33]">Summarize</p>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Choose Short, Medium or Long and get the highest-scoring sentences back.
                    </p>
                </div>
                <div class="card p-6">
                    <p class="font-display text-[21px] font-semibold leading-[1.33] text-accent-blue">Extract keywords</p>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Top terms ranked by TF-IDF, with bigrams like &ldquo;machine learning&rdquo;.
                    </p>
                </div>
                <div class="card p-6">
                    <p class="font-display text-[21px] font-semibold leading-[1.33] text-accent-blue">Keep &amp; download</p>
                    <p class="mt-2 font-sans text-[14px] leading-[1.6] text-ink-muted">
                        Save results to your history, then export them as .txt, .md or PDF.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="relative overflow-hidden border-t border-midnight-line bg-midnight">
        <div class="pointer-events-none absolute inset-0 glow-blue"></div>
        <div class="container-wide relative band text-center">
            <h2 class="heading-md mx-auto max-w-3xl text-white">
                Harness focused, private summarization for every set of notes
            </h2>
            <div class="mt-9 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('home') }}" class="btn btn-primary">Start summarizing</a>
                <a href="{{ route('home') }}#summarizer" class="btn btn-outline-dark">Try an example</a>
            </div>
        </div>
    </section>
@endsection
