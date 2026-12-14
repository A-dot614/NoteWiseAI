<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Splits text into sentences safely.
 *
 * Handles:
 *  - Abbreviations (e.g., Dr., i.e., Mr., etc.) so the inner dot is not a split point.
 *  - Decimal numbers (3.14) so the dot is not a split point.
 *  - Line breaks and bullet points as sentence boundaries.
 *  - Standard terminators (. ! ?) followed by whitespace or end of string.
 *
 * Sentences are returned in original order with their ending punctuation kept.
 */
class SentenceTokenizer
{
    private const SPLIT = "\x00SPLIT\x00";
    private const ABBR_DOT = "\x00ABBR\x00";
    private const DECIMAL_DOT = "\x00DEC\x00";

    /**
     * Common abbreviations that end with a period but are not sentence ends.
     * Lowercase, without the trailing dot.
     */
    private const ABBREVIATIONS = [
        'e.g', 'i.e', 'dr', 'mr', 'mrs', 'ms', 'miss', 'prof', 'sr', 'jr',
        'vs', 'etc', 'approx', 'fig', 'vol', 'no', 'st', 'mt', 'ft',
        'inc', 'ltd', 'co', 'corp', 'u.s', 'u.k', 'ph.d', 'm.a', 'b.a',
        'dept', 'univ', 'govt', 'rev', 'hon', 'rev',
    ];

    public function tokenize(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }

        // Protect decimal points: digit.digit -> digit~DEC~digit
        $text = preg_replace('/(\d)\.(\d)/u', '$1' . self::DECIMAL_DOT . '$2', $text);

        // Protect abbreviation dots: "Dr." -> "Dr~ABBR~" (case-insensitive).
        if (self::ABBREVIATIONS !== []) {
            $pattern = '/\b(' . implode('|', array_map('preg_quote', self::ABBREVIATIONS)) . ')\./iu';
            $text = preg_replace_callback($pattern, static function (array $m): string {
                return $m[1] . self::ABBR_DOT;
            }, $text);
        }

        // Mark standard sentence terminators followed by whitespace or end of string.
        $text = preg_replace('/([.!?])(\s+|$)/u', '$1' . self::SPLIT, $text);

        // Bullet points and line breaks are boundaries.
        // Bullets must be handled before newlines so the line-start anchor works.
        $text = preg_replace('/^\s*[\-\*\+]\s+/m', self::SPLIT, $text);
        $text = preg_replace('/\r\n|\n|\r/u', self::SPLIT, $text);

        $raw = explode(self::SPLIT, $text);

        $sentences = [];
        foreach ($raw as $sentence) {
            // Restore protected dots.
            $sentence = str_replace(self::ABBR_DOT, '.', $sentence);
            $sentence = str_replace(self::DECIMAL_DOT, '.', $sentence);
            $sentence = trim($sentence);
            if ($sentence !== '') {
                $sentences[] = $sentence;
            }
        }

        return $sentences;
    }
}
