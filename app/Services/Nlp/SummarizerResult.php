<?php

declare(strict_types=1);

namespace App\Services\Nlp;

use App\Enums\SummaryLength;

/**
 * Result of a summarization run.
 */
class SummarizerResult
{
    /**
     * @param string $summary             The generated summary text
     * @param string $originalText        The original input text
     * @param SummaryLength $length       Requested summary length
     * @param array $keywords             Keywords with ['term'=>..,'score'=>..]
     * @param array $sentenceScores       Per-sentence TF-IDF scores
     * @param int $originalWordCount      Word count of original text
     * @param int $summaryWordCount       Word count of summary
     * @param float $compressionPercentage Compression percentage
     * @param float $readingTimeSaved     Reading time saved in minutes
     * @param int $sentenceCount          Total sentences in original
     * @param int $summarySentenceCount   Sentences kept in summary
     * @param string $engine              Which engine produced this: 'tfidf' or 'gemini'
     * @param string|null $fallbackNotice Notice shown when AI fell back to TF-IDF
     */
    public function __construct(
        public string $summary,
        public string $originalText,
        public SummaryLength $length,
        public array $keywords = [],
        public array $sentenceScores = [],
        public int $originalWordCount = 0,
        public int $summaryWordCount = 0,
        public float $compressionPercentage = 0.0,
        public float $readingTimeSaved = 0.0,
        public int $sentenceCount = 0,
        public int $summarySentenceCount = 0,
        public string $engine = 'tfidf',
        public ?string $fallbackNotice = null,
    ) {
    }
}
