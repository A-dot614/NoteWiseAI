<?php

namespace Tests\Unit;

use App\Services\Nlp\TfIdfCalculator;
use Tests\TestCase;

class TfIdfCalculatorTest extends TestCase
{
    public function test_computes_tf_idf_for_simple_corpus(): void
    {
        $calculator = new TfIdfCalculator();

        $result = $calculator->compute([
            ['apple', 'banana', 'apple'],
            ['banana', 'orange'],
            ['apple', 'orange', 'orange', 'orange'],
        ]);

        $this->assertIsArray($result['terms']);
        $this->assertIsArray($result['docs']);
        $this->assertIsArray($result['idf']);
        $this->assertCount(3, $result['docs']);
        $this->assertArrayHasKey('apple', $result['idf']);
        $this->assertArrayHasKey('banana', $result['idf']);
        $this->assertArrayHasKey('orange', $result['idf']);
    }

    public function test_idf_is_higher_for_rare_terms(): void
    {
        $calculator = new TfIdfCalculator();

        $result = $calculator->compute([
            ['apple', 'banana'],
            ['apple', 'banana'],
            ['orange'],
        ]);

        $idf = $result['idf'];

        // 'orange' appears in 1 of 3 docs -> higher IDF than 'apple' (2 of 3).
        $this->assertTrue($idf['orange'] > $idf['apple']);
        $this->assertTrue($idf['orange'] > $idf['banana']);
    }

    public function test_tf_is_normalized_by_document_length(): void
    {
        $calculator = new TfIdfCalculator();

        $result = $calculator->compute([
            ['apple', 'apple'],
            ['apple'],
        ]);

        // TF for 'apple' in doc 0 is 2/2 = 1.0, in doc 1 is 1/1 = 1.0.
        $this->assertSame(1.0, $result['docs'][0]['apple']);
        $this->assertSame(1.0, $result['docs'][1]['apple']);
    }

    public function test_empty_input_returns_empty_structure(): void
    {
        $calculator = new TfIdfCalculator();

        $result = $calculator->compute([]);

        $this->assertSame([], $result['terms']);
        $this->assertSame([], $result['docs']);
        $this->assertSame([], $result['idf']);
    }
}
