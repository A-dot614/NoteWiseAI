<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Computes TF-IDF treating each sentence as a "document" and the whole note as
 * the corpus.
 *
 * TF (normalized)      = count(term in sentence) / total terms in sentence
 * IDF (smoothed)       = log((1 + N) / (1 + df)) + 1
 * TF-IDF               = TF * IDF
 *
 * @return array{
 *     terms: list<string>,                 // unique terms across the corpus
 *     docs: list<array<string, float>>,    // per-sentence term => tf-idf score
 *     idf: array<string, float>,           // term => idf value
 * }
 */
class TfIdfCalculator
{
    public function compute(array $documents): array
    {
        $N = count($documents);

        if ($N === 0) {
            return ['terms' => [], 'docs' => [], 'idf' => []];
        }

        $df = [];
        $docs = [];

        // First pass: term frequency per document + document frequency.
        foreach ($documents as $i => $words) {
            $docLength = count($words);
            $counts = array_count_values($words);
            $docScores = [];

            foreach ($counts as $term => $count) {
                $df[$term] = ($df[$term] ?? 0) + 1;
                $tf = $docLength > 0 ? (float) $count / (float) $docLength : 0.0;
                $docScores[$term] = $tf; // multiplied by IDF in the second pass
            }

            $docs[$i] = $docScores;
        }

        // IDF values (smoothed).
        $idf = [];
        foreach ($df as $term => $documentFrequency) {
            $idf[$term] = log((1.0 + $N) / (1.0 + $documentFrequency)) + 1.0;
        }

        // Second pass: TF * IDF.
        foreach ($docs as $i => &$docScores) {
            foreach ($docScores as $term => $tf) {
                $docScores[$term] = $tf * ($idf[$term] ?? 1.0);
            }
        }
        unset($docScores);

        return [
            'terms' => array_keys($df),
            'docs' => array_values($docs),
            'idf' => $idf,
        ];
    }
}
