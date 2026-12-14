<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Scores each sentence so the most informative ones can be selected.
 *
 * Base score:
 *     sum of TF-IDF of the sentence's terms / sentence length
 *
 * Adjustments:
 *  - Position bonus: first and last sentences (+10%).
 *  - Keyword bonus: sentences containing top keywords (+5% per hit).
 *  - Definition bonus: definition-like phrases ("is defined as", etc.) (+15%).
 *  - Length penalty: very short (< 3 terms) or very long (> 60 terms) sentences.
 *
 * @param list<string> $sentences    sentences in original order
 * @param list<array<string, float>> $tfIdfDocs per-sentence term => tf-idf
 * @param array<string, float>       $idf      term => idf
 * @param list<string>               $topKeywords top keyword terms (lowercased)
 *
 * @return array<int, float> sentence index => score
 */
class SentenceScorer
{
    private const POSITION_BONUS = 1.10;
    private const KEYWORD_BONUS_PER_HIT = 1.05;
    private const DEFINITION_BONUS = 1.15;
    private const SHORT_PENALTY = 0.60;
    private const LONG_PENALTY = 0.80;

    private const SHORT_LIMIT = 3;
    private const LONG_LIMIT = 60;

    /**
     * Definition-like patterns that usually carry key information.
     */
    private const DEFINITION_PATTERNS = [
        '/\bis defined as\b/i',
        '/\bis called\b/i',
        '/\bis known as\b/i',
        '/\brefers to\b/i',
        '/\bmeans\b/i',
        '/\bstands for\b/i',
        '/\bis a\b/i',
        '/\bconsists of\b/i',
    ];

    public function score(
        array $sentences,
        array $tfIdfDocs,
        array $idf,
        array $topKeywords
    ): array {
        $count = count($sentences);
        $topKeywords = array_flip(array_map('mb_strtolower', $topKeywords));

        $scores = [];

        foreach ($sentences as $i => $sentence) {
            $score = 0.0;

            $terms = (new WordTokenizer())->tokenize($sentence);
            $termCount = count($terms);

            $doc = $tfIdfDocs[$i] ?? [];

            if ($termCount > 0) {
                $sum = 0.0;
                foreach ($terms as $term) {
                    $sum += $doc[$term] ?? 0.0;
                }
                $score = $sum / (float) $termCount;
            }

            // Position bonus: first and last sentences tend to be important.
            if ($count > 1 && ($i === 0 || $i === $count - 1)) {
                $score *= self::POSITION_BONUS;
            }

            // Keyword bonus: reward sentences that mention top keywords.
            $keywordHits = 0;
            foreach ($terms as $term) {
                if (isset($topKeywords[$term])) {
                    $keywordHits++;
                }
            }
            if ($keywordHits > 0) {
                $score *= self::KEYWORD_BONUS_PER_HIT ** $keywordHits;
            }

            // Definition-like bonus.
            if ($this->isDefinitionLike($sentence)) {
                $score *= self::DEFINITION_BONUS;
            }

            // Length penalties.
            if ($termCount < self::SHORT_LIMIT) {
                $score *= self::SHORT_PENALTY;
            } elseif ($termCount > self::LONG_LIMIT) {
                $score *= self::LONG_PENALTY;
            }

            $scores[$i] = (float) $score;
        }

        return $scores;
    }

    private function isDefinitionLike(string $sentence): bool
    {
        foreach (self::DEFINITION_PATTERNS as $pattern) {
            if (preg_match($pattern, $sentence)) {
                return true;
            }
        }

        return false;
    }
}
