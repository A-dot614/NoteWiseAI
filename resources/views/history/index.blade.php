@extends('layouts.notewise')

@section('title', 'History — NoteWise')

@section('content')
    {{-- Header --}}
    <section class="band-tight border-b border-hairline bg-surface">
        <div class="container-wide flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow text-primary-deep">History</p>
                <h1 class="heading-md mt-3 text-ink-heading">Summary history</h1>
                <p class="mt-2 font-sans text-[15px] leading-[1.6] text-ink-muted">
                    Every summary you saved while logged in, newest first.
                </p>
            </div>
            <a href="{{ route('home') }}#summarizer" class="btn btn-primary btn-sm self-start sm:self-auto">
                New summary
            </a>
        </div>
    </section>

    {{-- Table --}}
    <section class="band-tight bg-canvas">
        <div class="container-wide">
            @if(session('status'))
                <div class="mb-6 rounded-[4px] border border-hairline bg-surface px-4 py-3 font-sans text-[13px] text-ink">
                    {{ session('status') }}
                </div>
            @endif

            @if($summaries->count())
                <div class="card overflow-hidden rounded-[9px]">
                    <div class="overflow-x-auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Length</th>
                                    <th scope="col">Engine</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Words</th>
                                    <th scope="col">Compression</th>
                                    <th scope="col" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($summaries as $summary)
                                    <tr>
                                        <td class="max-w-[320px]">
                                            <a href="{{ route('history.show', $summary) }}" class="font-display text-[14px] font-semibold text-primary transition hover:text-primary-deep">
                                                {{ $summary->title }}
                                            </a>
                                            <p class="mt-1 font-sans text-[12px] leading-[1.6] text-lavender">
                                                {{ mb_strimwidth($summary->original_text, 0, 60, '...') }}
                                            </p>
                                        </td>
                                        <td>
                                            <span class="badge badge-neutral">{{ ucfirst($summary->length_type) }}</span>
                                        </td>
                                        <td>
                                            @if($summary->engine === 'gemini')
                                                <span class="badge badge-ai">AI · Gemini</span>
                                            @else
                                                <span class="badge badge-neutral">TF-IDF</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-ink-muted">
                                            {{ $summary->created_at->format('M d, Y · H:i') }}
                                        </td>
                                        <td class="whitespace-nowrap">
                                            {{ number_format($summary->original_word_count) }} &rarr; {{ number_format($summary->summary_word_count) }}
                                        </td>
                                        <td>{{ $summary->compressionPercentage() }}%</td>
                                        <td>
                                            <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                                <a href="{{ route('history.show', $summary) }}" class="font-sans text-[13px] font-medium text-primary hover:text-primary-deep">View</a>
                                                @can('download', $summary)
                                                    <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'txt']) }}" class="font-sans text-[13px] text-ink-muted hover:text-ink">.txt</a>
                                                    <a href="{{ route('summaries.download', ['summary' => $summary->id, 'format' => 'md']) }}" class="font-sans text-[13px] text-ink-muted hover:text-ink">.md</a>
                                                @endcan
                                                <form action="{{ route('history.destroy', $summary) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Delete this summary?')" class="font-sans text-[13px] text-danger hover:underline">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{ $summaries->links('pagination.notewise') }}
            @else
                <div class="card p-10 text-center sm:p-16">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg border border-hairline bg-frost text-primary">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="heading-sm mt-5 text-ink-heading">No summaries yet</h2>
                    <p class="mt-2 font-sans text-[15px] text-ink-muted">
                        Summaries you create while logged in will appear here.
                    </p>
                    <div class="mt-7">
                        <a href="{{ route('home') }}#summarizer" class="btn btn-primary">Create your first summary</a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
