@extends('layouts.notewise')

@section('title', 'Summary · ' . $summary->title . ' — NoteWise')

@section('content')
    {{-- Header --}}
    <section class="border-b border-hairline bg-surface py-14 md:py-20">
        <div class="container-wide">
            <a href="{{ route('history.index') }}" class="link-arrow text-[14px]">
                <span class="arrow">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                    </svg>
                </span>
                Back to history
            </a>

            <div class="mt-6 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="eyebrow text-primary-deep">Saved summary</p>
                    <h1 class="heading-sm mt-3 max-w-2xl text-ink-heading sm:text-[36px]">{{ $summary->title }}</h1>
                    <p class="mt-3 font-sans text-[14px] text-ink-muted">
                        {{ $summary->created_at->format('M d, Y · H:i') }} &middot;
                        {{ ucfirst($summary->length_type) }} length &middot; {{ $summary->language }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'txt']) }}" class="download-btn">.txt</a>
                    <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'md']) }}" class="download-btn">.md</a>
                    <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'pdf']) }}" class="download-btn">PDF</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Body --}}
    <section class="band-tight bg-canvas">
        <div class="container-wide">
            <div class="mx-auto max-w-4xl">
                <div class="card p-6 sm:p-9">
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-5">
                        <div class="stat">
                            <div class="stat-label">Original words</div>
                            <div class="stat-value">{{ number_format($summary->original_word_count) }}</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Summary words</div>
                            <div class="stat-value">{{ number_format($summary->summary_word_count) }}</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Compression</div>
                            <div class="stat-value">{{ $summary->compressionPercentage() }}%</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Reading time saved</div>
                            <div class="stat-value">{{ $summary->readingTimeSaved() }} min</div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Engine</div>
                            <div class="stat-value">{{ $summary->engine === 'gemini' ? 'AI · Gemini' : 'TF-IDF' }}</div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <p class="mb-2 block font-display text-[10px] font-bold uppercase tracking-[0.88px] text-ink-muted">Summary</p>
                        <div class="whitespace-pre-wrap break-words border-l-2 border-primary pl-5 font-sans text-[16px] leading-[1.7] text-ink">
                            {{ $summary->summary_text }}
                        </div>
                    </div>

                    @php $keywords = (array) $summary->keywords; @endphp
                    @if(count($keywords))
                        <div class="mt-8">
                            <p class="mb-2 block font-display text-[10px] font-bold uppercase tracking-[0.88px] text-ink-muted">Keywords</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($keywords as $keyword)
                                    <span class="tag">{{ $keyword }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('history.destroy', $summary) }}" method="POST" class="mt-8 border-t border-hairline pt-6">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this summary?')" class="inline-flex h-11 items-center justify-center rounded-lg border-2 border-danger bg-surface px-5 font-display text-[13px] font-bold tracking-[0.26px] text-danger transition hover:bg-danger hover:text-white">
                            Delete summary
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
