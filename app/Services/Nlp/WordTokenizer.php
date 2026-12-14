<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Tokenizes text into lowercase, unicode-safe words.
 *
 * Uses mb_* functions and the \p{L} Unicode property so that letters from any
 * script (including Urdu / Arabic in the future) are treated as word characters.
 * Punctuation and numbers are stripped.
 */
class WordTokenizer
{
    public function tokenize(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');

        // Extract sequences of Unicode letters and combining marks so that
        // scripts like Urdu, Arabic and Devanagari stay intact.
        preg_match_all('/[\p{L}\p{M}]+/u', $text, $matches);

        return $matches[0] ?? [];
    }
}
