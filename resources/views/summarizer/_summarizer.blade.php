@*
Summarizer form partial.
Receives optional $result (server-rendered result for normal form-post fallback)
and optional $sourceText (textarea prefill).
*@

<?php
use App\Enums\SummaryLength;
use App\Services\Ai\SummarizerManager;
$lengthOptions = SummaryLength::options();
$result = $result ?? null;
$sourceText = $sourceText ?? old('text', '');
$modes = $modes ?? app(SummarizerManager::class)->modes();
$selectedMode = $selectedMode ?? old('mode', SummarizerManager::MODE_TFIDF);
?>

<div class="max-w-3xl mx-auto">
    <!-- Form card -->
    <div class="card p-6 sm:p-9">
        <form id="summarize-form" action="{{ route('summarize') }}" method="POST" novalidate>
            @csrf

            <div class="mb-6">
                <label for="notes-text" class="mb-2 block font-display text-[21px] font-bold tracking-[-0.2px] text-ink-heading">
                    Paste your study notes
                </label>
                <textarea id="notes-text" name="text" rows="11" class="field resize-y min-h-[220px] bg-surface">{{ $sourceText }}</textarea>
                <div class="mt-2 flex items-center justify-between font-display text-[10px] font-bold uppercase tracking-[0.88px] text-ink-muted">
                    <span><span id="word-count">0</span> words</span>
                    <span><span id="char-count">0</span> characters</span>
                </div>
                <p class="mt-1 font-sans text-[13px] leading-[1.6] text-ink-muted">
                    Minimum 50 words &middot; Maximum 20,000 characters
                </p>
            </div>

            <!-- Summary length -->
            <div class="mb-6 flex flex-wrap items-center gap-4 border-t border-hairline pt-5">
                <span class="font-display text-[15px] font-semibold text-ink">Summary length</span>

                <div class="flex flex-1 flex-wrap gap-2">
                    @foreach($lengthOptions as $opt)
                        <label class="cursor-pointer select-none">
                            <input type="radio" name="length" value="{{ $opt['value'] }}"{{
                                ($opt['value'] === 'medium') ? ' checked' : ''
                            }} class="peer sr-only" onchange="window.selectedLength='{{ $opt['value'] }}'">
                            <span class="tab-option peer-checked:border-primary-deep peer-checked:bg-primary-deep peer-checked:text-white">{{ $opt['label'] }}</span>
                        </label>
                    @endforeach
                </div>

                <a href="#" onclick="return loadExample()" id="try-example" class="link-arrow text-[14px]">
                    Try example
                    <span class="arrow">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Summarization mode selector -->
            <div class="mb-6 border-t border-hairline pt-5">
                <span class="font-display text-[15px] font-semibold text-ink">Summarization mode</span>

                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach($modes as $mode)
                        <label class="flex cursor-pointer select-none items-start gap-3 rounded-lg border border-hairline bg-surface p-4 transition hover:border-[#b9c3e8] has-[:checked]:border-primary-deep has-[:checked]:bg-frost {{ !$mode['available'] ? 'opacity-50' : '' }}">
                            <input type="radio" name="mode" value="{{ $mode['value'] }}" {{
                                ($selectedMode === $mode['value']) ? ' checked' : ''
                            }} class="mt-0.5 h-4 w-4 accent-[#003dff] {{ !$mode['available'] ? 'disabled' : '' }}" onchange="window.selectedMode='{{ $mode['value'] }}'">
                            <div>
                                <span class="block font-display text-[15px] font-semibold text-ink">
                                    {{ $mode['label'] }}
                                </span>
                                <span class="mt-0.5 block font-sans text-[13px] leading-[1.5] text-ink-muted">{{ $mode['description'] }}</span>
                                @if(!$mode['available'] && isset($mode['disabledHint']))
                                    <span class="mt-1 block font-sans text-[12px] text-danger">{{ $mode['disabledHint'] }}</span>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button id="summarize-btn" type="submit" class="btn btn-primary w-full">
                    <span id="btn-text">Summarize notes</span>
                    <span id="btn-spinner" class="spinner hidden"></span>
                </button>
            </div>

            <p id="error-msg" class="mt-4 hidden rounded-[4px] border border-danger/40 bg-[#fdf2f2] p-3 font-sans text-[13px] text-danger"></p>
        </form>
    </div>

    <!-- Result section (filled by AJAX or server-rendered on normal post fallback) -->
    <div id="result-section" class="mt-8">
        @if($result)
            @include('summarizer._result', ['result' => $result])
        @endif
    </div>
</div>

<script>
    // Expose example text and length for the page-level JS.
    window.notewiseExampleText = @json($exampleText);
    window.notewiseLengthOptions = @json($lengthOptions);
    window.notewiseModes = @json($modes);
    window.selectedLength = 'medium';
    window.selectedMode = @json($selectedMode);

    (function () {
        var form = document.getElementById('summarize-form');
        var textarea = document.getElementById('notes-text');
        var wordCountEl = document.getElementById('word-count');
        var charCountEl = document.getElementById('char-count');
        var btn = document.getElementById('summarize-btn');
        var btnText = document.getElementById('btn-text');
        var btnSpinner = document.getElementById('btn-spinner');
        var errorEl = document.getElementById('error-msg');
        var resultSection = document.getElementById('result-section');

        function updateCounter() {
            var text = textarea.value;
            var words = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
            var chars = text.length;
            wordCountEl.textContent = words;
            charCountEl.textContent = chars;
        }

        textarea.addEventListener('input', updateCounter);
        updateCounter();

        function setLoading(loading) {
            if (loading) {
                btn.disabled = true;
                btnText.textContent = 'Summarizing…';
                btnSpinner.classList.remove('hidden');
                errorEl.classList.add('hidden');
                resultSection.classList.add('hidden');
                resultSection.innerHTML = '';
            } else {
                btn.disabled = false;
                btnText.textContent = 'Summarize notes';
                btnSpinner.classList.add('hidden');
            }
        }

        function showError(message) {
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
        }

        function renderResult(data) {
            var stats = data.stats || {};
            var keywords = data.keywords || [];
            var meta = data.meta || {};
            var engineBadge = (meta.engine === 'gemini')
                ? '<span class="badge badge-ai">AI · Gemini</span>'
                : '<span class="badge badge-neutral">TF-IDF</span>';

            var fallbackNoticeHtml = (meta.fallback_notice)
                ? '<div class="mb-5 rounded-[4px] border border-hairline bg-frost px-4 py-3"><p class="font-sans text-[13px] leading-[1.6] text-ink">' +
                  (meta.fallback_notice || 'AI unavailable, used fast mode.') + '</p></div>'
                : '';

            var badgesHtml = keywords.map(function (k) {
                return '<span class="tag keyword-badge" data-term="' +
                    (k.term || '').replace(/"/g, '&quot;') + '" title="TF-IDF score: ' + Number(k.score || 0).toFixed(3) + '">' +
                    (k.term || '') + ' <span class="badge-score text-ink-muted">' + Number(k.score || 0).toFixed(3) + '</span></span>';
            }).join('');

            var saved = !!data.saved;
            var summaryId = data.summary_id || null;

            var downloadHtml;
            if (saved && summaryId) {
                downloadHtml = '<a href="' + window.routeSummariesDownload(summaryId, 'txt') + '" class="download-btn">' +
                    '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>Download .txt</a>' +
                    '<a href="' + window.routeSummariesDownload(summaryId, 'md') + '" class="download-btn">' +
                    '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>Download .md</a>' +
                    '<a href="' + window.routeSummariesDownload(summaryId, 'pdf') + '" class="download-btn">' +
                    '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>Download PDF</a>';
            } else {
                downloadHtml = '<form action="' + window.routeDownloadGuest + '" method="POST" class="flex flex-wrap gap-2">' +
                    '<input type="hidden" name="text" value="">' +
                    '<input type="hidden" name="summary" value="">' +
                    '<input type="hidden" name="keywords" value="">' +
                    '<input type="hidden" name="length" value="' + (meta.length || 'medium') + '">' +
                    '<input type="hidden" name="_token" value="' + window.notewiseCsrfToken + '">' +
                    '<button type="submit" name="format" value="txt" class="download-btn btn-download-txt" data-format="txt">.txt</button>' +
                    '<button type="submit" name="format" value="md" class="download-btn btn-download-md" data-format="md">.md</button>' +
                    '<button type="submit" name="format" value="pdf" class="download-btn btn-download-pdf" data-format="pdf">PDF</button>' +
                    '</form>';
            }

            var html = '<div class="card p-6 sm:p-8">' +
                '<div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-5">' +
                '<div class="flex items-center gap-3">' +
                '<h3 class="font-display text-[21px] font-bold tracking-[-0.2px] text-ink-heading">Summary</h3>' +
                engineBadge +
                '</div>' +
                '<button onclick="copySummary()" class="btn btn-outline-light btn-xs" id="copy-btn" title="Copy summary to clipboard">' +
                '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg> Copy' +
                '</button>' +
                '</div>' +
                fallbackNoticeHtml +
                '<div class="mb-6 whitespace-pre-wrap break-words font-sans text-[16px] leading-[1.6] text-ink-muted" id="summary-text">' +
                (data.summary || '') +
                '</div>' +
                (keywords.length ? '<div class="mb-6"><span class="mb-2 block font-display text-[10px] font-bold uppercase tracking-[0.88px] text-ink-muted">Keywords</span>' +
                '<div class="flex flex-wrap gap-2" id="keywords-badges">' + badgesHtml + '</div></div>' : '') +
                '<div class="grid grid-cols-2 gap-3 md:grid-cols-4">' +
                '<div class="stat"><div class="stat-label">Original words</div><div class="stat-value">' + (stats.original_words || 0) + '</div></div>' +
                '<div class="stat"><div class="stat-label">Summary words</div><div class="stat-value">' + (stats.summary_words || 0) + '</div></div>' +
                '<div class="stat"><div class="stat-label">Compression</div><div class="stat-value">' + (stats.compression || 0) + '%</div></div>' +
                '<div class="stat"><div class="stat-label">Reading time saved</div><div class="stat-value">' + (stats.reading_time_saved || 0) + ' min</div></div>' +
                '</div>' +
                '<div class="mt-6 flex flex-wrap gap-2 border-t border-hairline pt-5" id="download-actions">' + downloadHtml + '</div>' +
                '</div>';

            resultSection.innerHTML = html;
            resultSection.classList.remove('hidden');

            // Re-wire guest download form with actual values.
            var guestForm = resultSection.querySelector('#guest-download-form');
            if (guestForm) {
                guestForm.querySelector('input[name="text"]').value = document.getElementById('notes-text').value;
                guestForm.querySelector('input[name="summary"]').value = data.summary || '';
                guestForm.querySelector('input[name="keywords"]').value = JSON.stringify(keywords);
            }
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            var text = textarea.value.trim();
            if (text.split(/\s+/).filter(Boolean).length < 50) {
                showError('Please enter at least 50 words.');
                textarea.focus();
                return;
            }

            setLoading(true);

            try {
                var formData = new FormData(form);
                formData.set('length', window.selectedLength || 'medium');
                formData.set('mode', window.selectedMode || 'tfidf');

                var response = await fetch(window.routeSummarize, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': window.notewiseCsrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    if (response.status === 429) {
                        throw new Error('Too many requests. Please wait before summarizing again.');
                    }
                    var errData = await response.json().catch(function () { return {}; });
                    throw new Error(errData.message || 'Summarization failed. Please try again.');
                }

                var data = await response.json();
                renderResult(data);
            } catch (err) {
                showError(err.message || 'Something went wrong.');
            } finally {
                setLoading(false);
            }
        });
    })();

    function loadExample() {
        var textarea = document.getElementById('notes-text');
        if (textarea && window.notewiseExampleText) {
            textarea.value = window.notewiseExampleText;
            var event = new Event('input', { bubbles: true });
            textarea.dispatchEvent(event);
            textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return false;
    }

    function copySummary() {
        var el = document.getElementById('summary-text');
        if (!el) return;
        var text = el.textContent;
        navigator.clipboard.writeText(text).then(function () {
            var btn = document.getElementById('copy-btn');
            var original = btn.innerHTML;
            btn.innerHTML = '<svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Copied!';
            setTimeout(function () { btn.innerHTML = original; }, 1500);
        });
    }
</script>
