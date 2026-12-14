<?php

namespace Tests\Unit;

use App\Services\Nlp\KeywordExtractor;
use App\Services\Nlp\TfIdfCalculator;
use Tests\TestCase;

class KeywordExtractorTest extends TestCase
{
    public function test_returns_top_keywords_by_aggregate_tf_idf(): void
    {
        $extractor = new KeywordExtractor();
        $calculator = new TfIdfCalculator();

        $sentences = [
            'Machine learning is a branch of artificial intelligence.',
            'Machine learning models learn from data.',
            'Artificial intelligence transforms industries.',
        ];

        $tokenizer = new \App\Services\Nlp\WordTokenizer();
        $stopWords = new \App\Services\Nlp\StopWords('en');

        $docs = [];
        foreach ($sentences as $s) {
            $docs[] = $stopWords->filter($tokenizer->tokenize($s));
        }

        $tfIdf = $calculator->compute($docs);

        $keywords = $extractor->extract($sentences, $tfIdf['docs'], $tfIdf['idf'], 5);

        $this->assertIsArray($keywords);
        $this->assertCount(5, $keywords);
        $this->assertNotEmpty($keywords);

        foreach ($keywords as $keyword) {
            $this->assertArrayHasKey('term', $keyword);
            $this->assertArrayHasKey('score', $keyword);
            $this->assertIsFloat($keyword['score']);
        }

        // Scores should be in descending order.
        $scores = array_column($keywords, 'score');
        $this->assertTrue($this->isSortedDesc($scores));
    }

    public function test_detects_common_bigrams(): void
    {
        $extractor = new KeywordExtractor();
        $calculator = new TfIdfCalculator();

        // "machine learning" repeated across sentences -> should be a bigram.
        $sentences = [
            'Machine learning is powerful.',
            'Machine learning models are useful.',
            'Machine learning requires data.',
        ];

        $tokenizer = new \App\Services\Nlp\WordTokenizer();
        $stopWords = new \App\Services\Nlp\StopWords('en');

        $docs = [];
        foreach ($sentences as $s) {
            $docs[] = $stopWords->filter($tokenizer->tokenize($s));
        }

        $tfIdf = $calculator->compute($docs);

        $keywords = $extractor->extract($sentences, $tfIdf['docs'], $tfIdf['idf'], 10);

        $terms = array_column($keywords, 'term');

        $this->assertContains('machine learning', $terms);
    }

    public function test_empty_input_returns_empty(): void
    {
        $extractor = new KeywordExtractor();
        $calculator = new TfIdfCalculator();

        $tfIdf = $calculator->compute([]);

        $keywords = $extractor->extract([], $tfIdf['docs'], $tfIdf['idf'], 10);

        $this->assertSame([], $keywords);
    }

    private function isSortedDesc(array $values): bool
    {
        for ($i = 1; $i < count($values); $i++) {
            if ($values[$i] > $values[$i - 1]) {
                return false;
            }
        }

        return true;
    }
}
