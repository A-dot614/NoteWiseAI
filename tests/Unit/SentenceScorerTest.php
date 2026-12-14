<?php

namespace Tests\Unit;

use App\Services\Nlp\SentenceScorer;
use App\Services\Nlp\StopWords;
use App\Services\Nlp\TfIdfCalculator;
use App\Services\Nlp\WordTokenizer;
use Tests\TestCase;

class SentenceScorerTest extends TestCase
{
    public function test_position_bonus_raises_first_and_last_sentences(): void
    {
        // All sentences identical -> identical base TF-IDF, so only bonuses apply.
        $sentences = [
            'Alpha beta gamma delta epsilon.',
            'Alpha beta gamma delta epsilon.',
            'Alpha beta gamma delta epsilon.',
        ];

        $scores = $this->scoreSentences($sentences);

        // First and last receive the position bonus; the middle does not.
        $this->assertTrue($scores[0] > $scores[1]);
        $this->assertTrue($scores[2] > $scores[1]);
        $this->assertSame($scores[0], $scores[2]);
    }

    public function test_short_sentences_are_penalized(): void
    {
        // Same terms and density -> same base TF-IDF. The short sentence gets
        // the short-sentence penalty, the longer one does not.
        $sentences = [
            'Alpha beta.',
            'Alpha beta alpha beta.',
        ];

        $scores = $this->scoreSentences($sentences);

        $this->assertTrue($scores[0] < $scores[1]);
    }

    public function test_returns_score_for_each_sentence(): void
    {
        $sentences = ['Hello world.', 'Goodbye world.'];

        $scores = $this->scoreSentences($sentences);

        $this->assertArrayHasKey(0, $scores);
        $this->assertArrayHasKey(1, $scores);
        $this->assertIsFloat($scores[0]);
    }

    /**
     * @return array<int, float>
     */
    private function scoreSentences(array $sentences): array
    {
        $tokenizer = new WordTokenizer();
        $stopWords = new StopWords('en');

        $docs = [];
        foreach ($sentences as $s) {
            $docs[] = $stopWords->filter($tokenizer->tokenize($s));
        }

        $tfIdf = (new TfIdfCalculator())->compute($docs);

        return (new SentenceScorer())->score($sentences, $tfIdf['docs'], $tfIdf['idf'], []);
    }
}
