@extends('layouts.notewise')

@section('title', 'Dashboard — NoteWise')

@section('content')
    <script>
        window.routeSummarize = "{{ route('summarize') }}";
        window.routeSummariesDownload = function (id, format) {
            return "{{ route('summaries.download', ['summary' => 0, 'format' => 'fmt']) }}".replace('/0/', '/' + id + '/').replace('fmt', format);
        };
        window.routeDownloadGuest = "{{ route('download.guest') }}";
        window.notewiseCsrfToken = "{{ csrf_token() }}";
    </script>

    {{-- Dashboard header --}}
    <section class="band-tight border-b border-hairline bg-surface">
        <div class="container-wide flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow text-primary-deep">Dashboard</p>
                <h1 class="heading-md mt-3 text-ink-heading">Your recent summaries</h1>
                <p class="mt-2 font-sans text-[15px] leading-[1.6] text-ink-muted">
                    Pick up where you left off, or start a new summary below.
                </p>
            </div>
            <a href="{{ route('history.index') }}" class="btn btn-outline-light btn-sm self-start sm:self-auto">
                View all history
            </a>
        </div>
    </section>

    {{-- Recent summaries --}}
    <section class="band-tight bg-canvas">
        <div class="container-wide">
            @if($recent->count())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($recent as $summary)
                        <div class="card flex flex-col p-6">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <span class="badge badge-neutral">{{ ucfirst($summary->length_type) }}</span>
                                <span class="font-display text-[11px] font-bold uppercase tracking-[0.1em] text-lavender">
                                    {{ $summary->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h3 class="title-lg line-clamp-2 text-ink-heading">{{ $summary->title }}</h3>
                            <p class="mb-5 mt-2 font-sans text-[13px] leading-[1.6] text-ink-muted">
                                {{ $summary->created_at->format('H:i') }} &middot;
                                {{ number_format($summary->original_word_count) }} &rarr; {{ number_format($summary->summary_word_count) }} words
                            </p>
                            <div class="mt-auto flex items-center justify-between gap-3 border-t border-hairline pt-4">
                                <a href="{{ route('history.show', $summary) }}" class="link-arrow text-[14px]">
                                    View summary
                                    <span class="arrow">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </span>
                                </a>
                                <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'txt']) }}" class="download-btn h-9 px-3 text-[12px]">
                                    .txt
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card p-10 text-center sm:p-16">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg border border-hairline bg-frost text-primary">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h2 class="heading-sm mt-5 text-ink-heading">No summaries yet</h2>
                    <p class="mt-2 font-sans text-[15px] text-ink-muted">Create your first summary below.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Summarizer --}}
    <section id="summarizer" class="band bg-canvas border-t border-hairline scroll-mt-24">
        <div class="container-wide">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow text-primary-deep">Summarizer</p>
                <h2 class="heading-md mt-3 text-ink-heading">Create a new summary</h2>
            </div>

            <div class="mt-12">
                @include('summarizer._summarizer', [
                    'result' => $result,
                    'sourceText' => $sourceText,
                    'exampleText' => null,
                ])
            </div>
        </div>
    </section>
@endsection
