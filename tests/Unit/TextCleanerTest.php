<?php

namespace Tests\Unit;

use App\Services\Nlp\TextCleaner;
use Tests\TestCase;

class TextCleanerTest extends TestCase
{
    public function test_normalizes_whitespace_and_line_endings(): void
    {
        $cleaner = new TextCleaner();

        $this->assertSame('hello world', $cleaner->clean("  hello   world  "));
        $this->assertSame("line one\nline two\nline three", $cleaner->clean("line one\r\nline two\rline three"));
        $this->assertSame('a b', $cleaner->clean("a\t\tb"));
    }

    public function test_strips_control_characters(): void
    {
        $cleaner = new TextCleaner();

        $this->assertSame('hello world', $cleaner->clean("hello\x00\x01world"));
    }

    public function test_keeps_sentence_punctuation(): void
    {
        $cleaner = new TextCleaner();

        $this->assertSame('Hello world. How are you?', $cleaner->clean('Hello world. How are you?'));
    }

    public function test_empty_string_returns_empty(): void
    {
        $cleaner = new TextCleaner();

        $this->assertSame('', $cleaner->clean(''));
        $this->assertSame('', $cleaner->clean('   '));
    }
}
