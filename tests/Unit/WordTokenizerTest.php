<?php

namespace Tests\Unit;

use App\Services\Nlp\WordTokenizer;
use Tests\TestCase;

class WordTokenizerTest extends TestCase
{
    private WordTokenizer $tokenizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tokenizer = new WordTokenizer();
    }

    public function test_lowercases_and_strips_punctuation(): void
    {
        $this->assertSame(
            ['hello', 'world', 'this', 'is', 'a', 'test'],
            $this->tokenizer->tokenize('Hello, world! This is a test.')
        );
    }

    public function test_is_unicode_safe(): void
    {
        $tokens = $this->tokenizer->tokenize('नमस्ते wereld');

        $this->assertContains('नमस्ते', $tokens);
        $this->assertContains('wereld', $tokens);
    }

    public function test_ignores_numbers_and_symbols(): void
    {
        $this->assertSame(
            ['version', 'three'],
            $this->tokenizer->tokenize('Version 3.0 — three!')
        );
    }

    public function test_empty_input_returns_empty_array(): void
    {
        $this->assertSame([], $this->tokenizer->tokenize(''));
        $this->assertSame([], $this->tokenizer->tokenize('!!! 123'));
    }
}
