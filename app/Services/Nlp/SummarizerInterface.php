<?php

declare(strict_types=1);

namespace App\Services\Nlp;

use App\Enums\SummaryLength;

/**
 * Contract for summarization services.
 *
 * Binding this in a service provider lets the application swap in an LLM-based
 * summarizer, an MCQ generator, or Urdu support without touching controllers.
 */
interface SummarizerInterface
{
    /**
     * Summarize the given text.
     *
     * @throws \InvalidArgumentException if the text is blank
     */
    public function summarize(string $text, SummaryLength $length, string $language = 'en'): SummarizerResult;

    /**
     * Whether the given language is supported by this implementation.
     */
    public function supports(string $language): bool;
}
