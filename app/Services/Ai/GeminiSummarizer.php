<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Ai\Agents\StudyNoteSummarizer;
use App\Enums\SummaryLength;
use App\Services\Nlp\SummarizerInterface;
use App\Services\Nlp\SummarizerResult;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use RuntimeException;
use Throwable;

/**
 * Gemini summarizer built on the official Laravel AI SDK.
 *
 * The SDK agent (StudyNoteSummarizer) declares a JSON schema, so the provider
 * returns a structured response that is always parseable. This class only maps
 * that response into the application's SummarizerResult.
 */
class GeminiSummarizer implements SummarizerInterface
{
    public const MAX_INPUT_CHARS = 20_000;

    public const DEFAULT_MODEL = 'gemini-2.5-flash';

    public const TIMEOUT_SECONDS = 30;

    /** Total attempts: the initial call plus one retry for connection issues. */
    public const MAX_ATTEMPTS = 2;

    /**
     * {@inheritDoc}
     */
    public function summarize(string $text, SummaryLength $length, string $language = 'en'): SummarizerResult
    {
        if (! $this->isAvailable()) {
            throw new RuntimeException('Gemini is not configured: GEMINI_API_KEY is missing.');
        }

        $text = trim($text);

        if ($text === '') {
            throw new RuntimeException('Cannot summarize empty text.');
        }

        $text = $this->truncate($text);

        try {
            $response = retry(
                self::MAX_ATTEMPTS,
                fn () => (new StudyNoteSummarizer($length, $language))->prompt(
                    prompt: $text,
                    provider: $this->provider(),
                    model: $this->model(),
                    timeout: self::TIMEOUT_SECONDS,
                ),
                300,
                fn (Throwable $exception): bool => $exception instanceof ProviderConnectionException,
            );
        } catch (Throwable $exception) {
            // Keep the provider detail in the log, not in the user-facing error.
            throw new RuntimeException(
                'Gemini request failed: '.$exception->getMessage(),
                0,
                $exception,
            );
        }

        $data = $response->toArray();

        return $this->buildResult($text, $data, $length);
    }

    /**
     * {@inheritDoc}
     */
    public function supports(string $language): bool
    {
        return true;
    }

    /**
     * Whether a Gemini API key is configured for the SDK provider.
     */
    public function isAvailable(): bool
    {
        return filled(config('ai.providers.gemini.key'));
    }

    /**
     * Provider name registered in config/ai.php.
     */
    public function provider(): string
    {
        return 'gemini';
    }

    /**
     * Model configured for NoteWise, falling back to the documented default.
     */
    public function model(): string
    {
        return (string) config(
            'ai.providers.gemini.models.text.default',
            self::DEFAULT_MODEL,
        );
    }

    /**
     * Build a domain result from the structured response.
     *
     * @param  array<string, mixed>  $data
     */
    private function buildResult(string $text, array $data, SummaryLength $length): SummarizerResult
    {
        $summary = is_string($data['summary'] ?? null) ? trim($data['summary']) : '';

        if ($summary === '') {
            throw new RuntimeException('Gemini returned an empty or malformed summary.');
        }

        $keywords = $this->strings($data['keywords'] ?? []);
        $keyPoints = $this->strings($data['key_points'] ?? []);

        if ($keywords === []) {
            throw new RuntimeException('Gemini returned no usable keywords.');
        }

        $keywords = array_slice(array_values(array_unique($keywords)), 0, 12);

        $originalWordCount = $this->wordCount($text);
        $summaryWordCount = $this->wordCount($summary);

        $compression = $originalWordCount > 0
            ? round((1.0 - ($summaryWordCount / $originalWordCount)) * 100.0, 1)
            : 0.0;

        $readingTimeSaved = max(0, $originalWordCount - $summaryWordCount) / 200.0;

        return new SummarizerResult(
            summary: $summary,
            originalText: $text,
            length: $length,
            keywords: array_map(
                static fn (string $term): array => ['term' => $term, 'score' => 1.0],
                $keywords,
            ),
            sentenceScores: [],
            originalWordCount: $originalWordCount,
            summaryWordCount: $summaryWordCount,
            compressionPercentage: (float) $compression,
            readingTimeSaved: round($readingTimeSaved, 1),
            sentenceCount: 0,
            summarySentenceCount: 0,
            engine: SummarizerManager::MODE_GEMINI,
            keyPoints: array_slice(array_values(array_unique($keyPoints)), 0, 8),
        );
    }

    /**
     * Keep only non-empty strings from a structured array.
     *
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $out = [];

        foreach ($value as $item) {
            if (is_string($item) && trim($item) !== '') {
                $out[] = trim($item);
            }
        }

        return $out;
    }

    /**
     * Truncate at the character limit, preferring a sentence boundary.
     */
    private function truncate(string $text): string
    {
        if (mb_strlen($text) <= self::MAX_INPUT_CHARS) {
            return $text;
        }

        $cut = mb_substr($text, 0, self::MAX_INPUT_CHARS);
        $lastStop = max(
            (int) mb_strrpos($cut, '.'),
            (int) mb_strrpos($cut, '!'),
            (int) mb_strrpos($cut, '?'),
            (int) mb_strrpos($cut, '۔'),
        );

        // Only honour the boundary when it does not throw away too much text.
        if ($lastStop > (int) (self::MAX_INPUT_CHARS * 0.8)) {
            $cut = mb_substr($cut, 0, $lastStop + 1);
        }

        return trim($cut);
    }

    /**
     * Unicode-aware word count (str_word_count only understands ASCII).
     */
    private function wordCount(string $text): int
    {
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return is_array($words) ? count($words) : 0;
    }
}
