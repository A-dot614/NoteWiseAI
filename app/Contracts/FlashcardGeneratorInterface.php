<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Stub for future flashcard generation from notes.
 *
 * Not implemented yet — see docs/ROADMAP.md for the integration plan.
 */
interface FlashcardGeneratorInterface
{
    /**
     * Generate flashcards (front/back) from a body of text.
     *
     * @return list<array{front: string, back: string}>
     *
     * @throws \Exception when not yet implemented
     */
    public function generate(string $text, int $count = 10): array;

    public function available(): bool;
}
