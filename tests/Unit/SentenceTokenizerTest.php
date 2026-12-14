<?php

namespace Tests\Unit;

use App\Services\Nlp\SentenceTokenizer;
use Tests\TestCase;

class SentenceTokenizerTest extends TestCase
{
    private SentenceTokenizer $tokenizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tokenizer = new SentenceTokenizer();
    }

    public function test_splits_on_standard_terminators(): void
    {
        $sentences = $this->tokenizer->tokenize('Hello world. This is a test! Is it working?');

        $this->assertSame([
            'Hello world.',
            'This is a test!',
            'Is it working?',
        ], $sentences);
    }

    public function test_does_not_split_at_abbreviations(): void
    {
        // "Dr." is an abbreviation and should not end the sentence.
        $sentences = $this->tokenizer->tokenize('Dr. Smith went to the market. He arrived late.');

        $this->assertSame([
            'Dr. Smith went to the market.',
            'He arrived late.',
        ], $sentences);
    }

    public function test_does_not_split_at_decimals(): void
    {
        $sentences = $this->tokenizer->tokenize('The value is 3.14. It is quite large.');

        $this->assertSame([
            'The value is 3.14.',
            'It is quite large.',
        ], $sentences);
    }

    public function test_handles_e_g_and_i_e(): void
    {
        $sentences = $this->tokenizer->tokenize('Many fruits, e.g. apples and bananas, are sweet. I like them.');

        $this->assertSame([
            'Many fruits, e.g. apples and bananas, are sweet.',
            'I like them.',
        ], $sentences);
    }

    public function test_treats_line_breaks_as_boundaries(): void
    {
        $sentences = $this->tokenizer->tokenize("First line.\nSecond line.\nThird line.");

        $this->assertSame([
            'First line.',
            'Second line.',
            'Third line.',
        ], $sentences);
    }

    public function test_treats_bullet_points_as_boundaries(): void
    {
        $sentences = $this->tokenizer->tokenize("- First item\n- Second item\n- Third item.");

        $this->assertSame([
            'First item',
            'Second item',
            'Third item.',
        ], $sentences);
    }

    public function test_no_punctuation_returns_single_sentence(): void
    {
        $sentences = $this->tokenizer->tokenize('Just one sentence with no punctuation');

        $this->assertSame(['Just one sentence with no punctuation'], $sentences);
    }

    public function test_empty_input_returns_empty_array(): void
    {
        $this->assertSame([], $this->tokenizer->tokenize(''));
        $this->assertSame([], $this->tokenizer->tokenize('   '));
    }

    public function test_keeps_original_order(): void
    {
        $text = 'Alpha. Beta. Gamma. Delta.';
        $sentences = $this->tokenizer->tokenize($text);

        $this->assertSame(['Alpha.', 'Beta.', 'Gamma.', 'Delta.'], $sentences);
    }
}
