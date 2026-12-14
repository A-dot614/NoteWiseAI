<?php

declare(strict_types=1);

namespace App\Services\Nlp;

use App\Enums\SummaryLength;
use InvalidArgumentException;

/**
 * Default TF-IDF based summarizer implementation.
 *
 * Orchestrates: TextCleaner -> SentenceTokenizer -> WordTokenizer -> StopWords ->
 * TfIdfCalculator -> SentenceScorer -> KeywordExtractor.
 *
 * Summary sentences are kept in their ORIGINAL order.
 */
class SummarizerService implements SummarizerInterface
{
    private const MIN_SENTENCES = 2;

    public function __construct(
        private TextCleaner $cleaner,
        private SentenceTokenizer $sentenceTokenizer,
        private TfIdfCalculator $tfIdfCalculator,
        private SentenceScorer $sentenceScorer,
        private KeywordExtractor $keywordExtractor,
    ) {
    }

    public function summarize(string $text, SummaryLength $length, string $language = 'en'): SummarizerResult
    {
        $original = $text;
        $cleaned = $this->cleaner->clean($text);

        $sentences = $this->sentenceTokenizer->tokenize($cleaned);
        $sentenceCount = count($sentences);

        // Edge case: no usable sentences.
        if ($sentenceCount === 0) {
            return new SummarizerResult(
                summary: '',
                originalText: $original,
                length: $length,
                originalWordCount: 0,
                summaryWordCount: 0,
            );
        }

        // Edge case: a single sentence cannot be meaningfully shortened.
        if ($sentenceCount === 1) {
            $summary = $sentences[0];
            return $this->buildResult($original, $summary, $length, [], [], $sentenceCount, 1);
        }

        $stopWords = new StopWords($language);
        $tokenizer = new WordTokenizer();

        // Each sentence is a document; stopword-free tokens are indexed.
        $documents = [];
        foreach ($sentences as $sentence) {
            $words = $stopWords->filter($tokenizer->tokenize($sentence));
            $documents[] = $words;
        }

        $tfIdf = $this->tfIdfCalculator->compute($documents);

        $keywords = $this->keywordExtractor->extract(
            $sentences,
            $tfIdf['docs'],
            $tfIdf['idf'],
            12
        );

        $topKeywordTerms = array_map(static fn (array $k) => $k['term'], $keywords);

        $scores = $this->sentenceScorer->score(
            $sentences,
            $tfIdf['docs'],
            $tfIdf['idf'],
            $topKeywordTerms
        );

        $keepCount = $this->keepCount($sentenceCount, $length);

        // Select top-scoring sentence indexes, then restore original order.
        arsort($scores);
        $selected = array_slice(array_keys($scores), 0, $keepCount);
        sort($selected);

        $summarySentences = [];
        foreach ($selected as $index) {
            $summarySentences[] = $sentences[$index] ?? '';
        }

        $summary = implode(' ', array_filter($summarySentences));

        return $this->buildResult(
            $original,
            $summary,
            $length,
            $keywords,
            $scores,
            $sentenceCount,
            count($summarySentences)
        );
    }

    public function supports(string $language): bool
    {
        return file_exists(resource_path('nlp/stopwords/' . $language . '.php'));
    }

    private function keepCount(int $sentenceCount, SummaryLength $length): int
    {
        $desired = (int) ceil($sentenceCount * $length->ratio());
        $desired = max(self::MIN_SENTENCES, $desired);

        return min($desired, $sentenceCount);
    }

    private function buildResult(
        string $original,
        string $summary,
        SummaryLength $length,
        array $keywords,
        array $sentenceScores,
        int $sentenceCount,
        int $summarySentenceCount
    ): SummarizerResult {
        $originalWordCount = str_word_count($original);
        $summaryWordCount = str_word_count($summary);

        $compression = $originalWordCount > 0
            ? round((1.0 - ($summaryWordCount / $originalWordCount)) * 100.0, 1)
            : 0.0;

        $readingTimeSaved = max(0, $originalWordCount - $summaryWordCount) / 200.0;

        return new SummarizerResult(
            summary: $summary,
            originalText: $original,
            length: $length,
            keywords: $keywords,
            sentenceScores: $sentenceScores,
            originalWordCount: $originalWordCount,
            summaryWordCount: $summaryWordCount,
            compressionPercentage: (float) $compression,
            readingTimeSaved: round($readingTimeSaved, 1),
            sentenceCount: $sentenceCount,
            summarySentenceCount: $summarySentenceCount,
        );
    }
}
