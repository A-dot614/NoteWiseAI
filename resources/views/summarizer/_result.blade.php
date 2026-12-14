@*
Renders a summarization result.
Expected $result shape:
[
  'saved' => bool,
  'summary_id' => int|null,
  'summary' => string,
  'keywords' => [['term'=>..,'score'=>..], ...],
  'stats' => ['original_words'=>..,'summary_words'=>..,'compression'=>..,'reading_time_saved'=>..],
  'meta' => ['sentence_count'=>..,'summary_sentence_count'=>..,'length'=>..,'language'=>..],
]
*@

<?php
$stats = $result['stats'] ?? [];
$keywords = $result['keywords'] ?? [];
$meta = $result['meta'] ?? [];
$saved = $result['saved'] ?? false;
$summaryId = $result['summary_id'] ?? null;
?>

<div id="result" class="card p-6 sm:p-8">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-5">
        <div class="flex items-center gap-3">
            <h3 class="font-display text-[21px] font-bold tracking-[-0.2px] text-ink-heading">Summary</h3>
            @if(isset($meta['engine']) && $meta['engine'] === 'gemini')
                <span class="badge badge-ai">AI · Gemini</span>
            @else
                <span class="badge badge-neutral">TF-IDF</span>
            @endif
        </div>
        <button onclick="copySummary()" class="btn btn-outline-light btn-xs" id="copy-btn" title="Copy summary to clipboard">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
            Copy
        </button>
    </div>

    @if(isset($meta['fallback_notice']) && $meta['fallback_notice'])
        <div class="mb-5 rounded-[4px] border border-hairline bg-frost px-4 py-3">
            <p class="font-sans text-[13px] leading-[1.6] text-ink">{{ $meta['fallback_notice'] }}</p>
        </div>
    @endif

    <div class="mb-6 whitespace-pre-wrap break-words font-sans text-[16px] leading-[1.6] text-ink-muted" id="summary-text">
        {{ $result['summary'] }}
    </div>

    @if(count($keywords))
        <div class="mb-6">
            <span class="mb-2 block font-display text-[10px] font-bold uppercase tracking-[0.88px] text-ink-muted">Keywords</span>
            <div class="flex flex-wrap gap-2" id="keywords-badges">
                @foreach($keywords as $keyword)
                    <span class="tag keyword-badge" data-term="{{ $keyword['term'] }}" title="TF-IDF score: {{ number_format((float)($keyword['score'] ?? 0), 3) }}">
                        {{ $keyword['term'] }}
                        <span class="badge-score text-ink-muted">{{ number_format((float)($keyword['score'] ?? 0), 3) }}</span>
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="stat">
            <div class="stat-label">Original words</div>
            <div class="stat-value">{{ $stats['original_words'] ?? 0 }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Summary words</div>
            <div class="stat-value">{{ $stats['summary_words'] ?? 0 }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Compression</div>
            <div class="stat-value">{{ $stats['compression'] ?? 0 }}%</div>
        </div>
        <div class="stat">
            <div class="stat-label">Reading time saved</div>
            <div class="stat-value">{{ $stats['reading_time_saved'] ?? 0 }} min</div>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2 border-t border-hairline pt-5" id="download-actions">
        @if($saved && $summaryId)
            <a href="{{ route('summaries.download', ['summary' => $summaryId, 'format' => 'txt']) }}" class="download-btn" data-format="txt">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download .txt
            </a>
            <a href="{{ route('summaries.download', ['summary' => $summaryId, 'format' => 'md']) }}" class="download-btn" data-format="md">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download .md
            </a>
            <a href="{{ route('summaries.download', ['summary' => $summaryId, 'format' => 'pdf']) }}" class="download-btn" data-format="pdf">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Download PDF
            </a>
        @else
            @guest
                <form id="guest-download-form" action="{{ route('download.guest') }}" method="POST" class="flex flex-wrap gap-2">
                    @csrf
                    <input type="hidden" name="text" value="{{ $result['source_text'] ?? '' }}">
                    <input type="hidden" name="summary" value="{{ $result['summary'] }}">
                    <input type="hidden" name="keywords" value='{{ json_encode($keywords) }}'>
                    <input type="hidden" name="length" value="{{ $meta['length'] ?? 'medium' }}">
                    <input type="hidden" name="format" value="txt">
                    <button type="submit" class="download-btn btn-download-txt" data-format="txt">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        .txt
                    </button>
                    <input type="hidden" name="format" value="md">
                    <button type="submit" class="download-btn btn-download-md" data-format="md">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        .md
                    </button>
                    <input type="hidden" name="format" value="pdf">
                    <button type="submit" class="download-btn btn-download-pdf" data-format="pdf">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        PDF
                    </button>
                </form>
            @endguest
        @endif
    </div>
</div>
