<?php

namespace Tests\Unit;

use App\Services\Nlp\StopWords;
use Tests\TestCase;

class StopWordsTest extends TestCase
{
    public function test_filters_common_english_stopwords(): void
    {
        $stopWords = new StopWords('en');

        $this->assertTrue($stopWords->isStopword('the'));
        $this->assertTrue($stopWords->isStopword('and'));
        $this->assertTrue($stopWords->isStopword('is'));
        $this->assertFalse($stopWords->isStopword('photosynthesis'));
        $this->assertFalse($stopWords->isStopword('machine'));
    }

    public function test_filter_removes_stopwords_preserving_order(): void
    {
        $stopWords = new StopWords('en');

        $filtered = $stopWords->filter(['the', 'quick', 'brown', 'fox', 'and', 'the', 'dog']);

        $this->assertSame(['quick', 'brown', 'fox', 'dog'], $filtered);
    }

    public function test_is_case_insensitive(): void
    {
        $stopWords = new StopWords('en');

        $this->assertTrue($stopWords->isStopword('The'));
        $this->assertTrue($stopWords->isStopword('THE'));
    }

    public function test_unknown_language_falls_back_gracefully(): void
    {
        $stopWords = new StopWords('xx');

        // Should not throw; falls back to English if available, else empty.
        $this->assertIsArray($stopWords->all());
    }
}
