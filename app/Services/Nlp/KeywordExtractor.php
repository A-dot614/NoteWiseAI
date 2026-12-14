<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Extracts top keywords by aggregate TF-IDF, with bigram detection and merging.
 *
 * Common bigrams (e.g. "machine learning") are detected across sentences and
 * scored from their component terms' TF-IDF. If a bigram outranks its parts,
 * those parts are removed from the unigram list to avoid redundancy.
 *
 * @param list<string>        $sentences sentences in original order
 * @param list<array<string, float>> $tfIdfDocs per-sentence term => tf-idf
 * @param array<string, float>       $idf term => idf
 *
 * @return list<array{term: string, score: float}>
 */
class KeywordExtractor
{
    public function extract(
        array $sentences,
        array $tfIdfDocs,
        array $idf,
        int $limit = 12
    ): array {
        // Aggregate TF-IDF per term across the whole corpus.
        $aggregate = [];
        foreach ($tfIdfDocs as $doc) {
            foreach ($doc as $term => $score) {
                $aggregate[$term] = ($aggregate[$term] ?? 0.0) + $score;
            }
        }

        arsort($aggregate);

        $candidates = [];
        foreach ($aggregate as $term => $score) {
            $candidates[] = ['term' => $term, 'score' => (float) $score, 'type' => 'unigram'];
        }

        // Detect and score common bigrams.
        $bigrams = $this->detectBigrams($sentences, $tfIdfDocs, $idf, $aggregate);
        foreach ($bigrams as $bigram => $score) {
            $candidates[] = ['term' => $bigram, 'score' => (float) $score, 'type' => 'bigram'];
        }

        usort($candidates, static fn (array $a, array $b) => $b['score'] <=> $a['score']);

        $selected = [];
        $usedWords = [];

        foreach ($candidates as $candidate) {
            if (count($selected) >= $limit) {
                break;
            }

            $words = explode(' ', $candidate['term']);

            // Skip if this candidate is mostly covered by an already chosen bigram.
            $overlap = false;
            foreach ($words as $word) {
                if (isset($usedWords[$word])) {
                    $overlap = true;
                    break;
                }
            }
            if ($overlap) {
                continue;
            }

            $selected[] = [
                'term' => $candidate['term'],
                'score' => $candidate['score'],
            ];

            foreach ($words as $word) {
                $usedWords[$word] = true;
            }
        }

        return array_values($selected);
    }

    /**
     * Detect common bigrams across sentences and score them.
     *
     * @return array<string, float> bigram => score
     */
    private function detectBigrams(
        array $sentences,
        array $tfIdfDocs,
        array $idf,
        array $aggregate
    ): array {
        $bigramFreq = [];
        $bigramScoreSum = [];

        $tokenizer = new WordTokenizer();

        foreach ($sentences as $i => $sentence) {
            $terms = $tokenizer->tokenize($sentence);
            // Only consider content terms (present in the TF-IDF vocabulary).
            $terms = array_values(array_filter($terms, static fn (string $t) => isset($idf[$t])));

            for ($j = 0; $j < count($terms) - 1; $j++) {
                $bigram = $terms[$j] . ' ' . $terms[$j + 1];
                $bigramFreq[$bigram] = ($bigramFreq[$bigram] ?? 0) + 1;

                $score = ($aggregate[$terms[$j]] ?? 0.0) + ($aggregate[$terms[$j + 1]] ?? 0.0);
                $bigramScoreSum[$bigram] = ($bigramScoreSum[$bigram] ?? 0.0) + $score;
            }
        }

        $bigrams = [];
        foreach ($bigramFreq as $bigram => $freq) {
            // Require a bigram to appear at least twice to be "common".
            if ($freq < 2) {
                continue;
            }

            // Score = average component TF-IDF across occurrences, scaled by frequency.
            $base = ($bigramScoreSum[$bigram] ?? 0.0) / max(1, $freq * 2);
            $bigrams[$bigram] = $base * (1.0 + 0.10 * ($freq - 1));
        }

        arsort($bigrams);

        return $bigrams;
    }
}
