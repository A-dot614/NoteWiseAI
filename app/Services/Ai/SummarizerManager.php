<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Enums\SummaryLength;
use App\Services\Nlp\SummarizerInterface;
use App\Services\Nlp\SummarizerResult;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Ai;

/**
 * SummarizerManager — picks the summarization engine and handles fallback.
 *
 * Modes:
 *   - 'tfidf'  : Always use the offline TF-IDF summarizer.
 *   - 'gemini' : Try Gemini via the Laravel AI SDK. If it fails (no key,
 *                timeout, quota, invalid JSON), fall back to TF-IDF and set
 *                fallbackNotice on the result.
 */
class SummarizerManager
{
    public const MODE_TFIDF = 'tfidf';
    public const MODE_GEMINI = 'gemini';

    public function __construct(
        private SummarizerInterface $tfidf,
        private GeminiSummarizer $gemini,
    ) {
    }

    /**
     * Summarize using the requested mode, with automatic fallback.
     *
     * @return array{result: SummarizerResult, usedMode: string, fallbackNotice: string|null}
     */
    public function summarize(string $text, SummaryLength $length, string $mode, string $language = 'en'): array
    {
        $mode = $this->normalizeMode($mode);

        if ($mode === self::MODE_GEMINI) {
            try {
                $result = $this->gemini->summarize($text, $length, $language);

                return [
                    'result' => $result,
                    'usedMode' => self::MODE_GEMINI,
                    'fallbackNotice' => null,
                ];
            } catch (\Throwable $e) {
                Log::warning('Gemini summarization failed, falling back to TF-IDF', [
                    'error' => $e->getMessage(),
                    'class' => get_class($e),
                ]);

                $result = $this->tfidf->summarize($text, $length, $language);
                $result->engine = self::MODE_TFIDF;
                $result->fallbackNotice = 'AI unavailable, used fast mode.';

                return [
                    'result' => $result,
                    'usedMode' => self::MODE_TFIDF,
                    'fallbackNotice' => $result->fallbackNotice,
                ];
            }
        }

        $result = $this->tfidf->summarize($text, $length, $language);
        $result->engine = self::MODE_TFIDF;

        return [
            'result' => $result,
            'usedMode' => self::MODE_TFIDF,
            'fallbackNotice' => null,
        ];
    }

    public function geminiAvailable(): bool
    {
        return $this->gemini->isAvailable();
    }

    public function modes(): array
    {
        $modes = [
            [
                'value' => self::MODE_TFIDF,
                'label' => 'Fast (TF-IDF, offline)',
                'description' => 'Local TF-IDF summarization. No API key needed.',
                'available' => true,
            ],
        ];

        if ($this->geminiAvailable()) {
            $modes[] = [
                'value' => self::MODE_GEMINI,
                'label' => 'AI (Gemini)',
                'description' => 'Google Gemini summarization via Laravel AI SDK.',
                'available' => true,
            ];
        } else {
            $modes[] = [
                'value' => self::MODE_GEMINI,
                'label' => 'AI (Gemini)',
                'description' => 'Disabled — set GEMINI_API_KEY to enable.',
                'available' => false,
                'disabledHint' => 'Get a free API key at https://makersuite.google.com/app/apikey',
            ];
        }

        return $modes;
    }

    private function normalizeMode(string $mode): string
    {
        return in_array($mode, [self::MODE_TFIDF, self::MODE_GEMINI], true)
            ? $mode
            : self::MODE_TFIDF;
    }
}
