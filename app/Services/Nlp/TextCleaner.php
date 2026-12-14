<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Normalizes raw input text while preserving the punctuation and line
 * breaks needed for safe sentence splitting.
 *
 * Responsibilities:
 *  - Normalize line endings (CRLF/CR -> LF).
 *  - Strip control / junk characters.
 *  - Collapse horizontal whitespace (spaces/tabs) to a single space.
 *  - Keep newlines and sentence-terminating punctuation intact.
 */
class TextCleaner
{
    private const CONTROL_CHARS = '/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f-\x9f]/u';

    public function clean(string $text): string
    {
        // Normalize line endings.
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        // Remove control / junk characters (replace with space to avoid gluing words).
        $text = preg_replace(self::CONTROL_CHARS, ' ', $text);

        // Collapse horizontal whitespace (not newlines) to a single space.
        $text = preg_replace('/[ \t\x0b\x0c]+/u', ' ', $text);

        return trim($text);
    }
}
