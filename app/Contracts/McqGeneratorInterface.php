<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Stub for future MCQ (multiple-choice question) generation from notes.
 *
 * Not implemented yet — see docs/ROADMAP.md for the integration plan.
 */
interface McqGeneratorInterface
{
    /**
     * Generate MCQs from a body of text.
     *
     * @return list<array{question: string, options: list<string>, correct: int, explanation?: string}>
     *
     * @throws \Exception when not yet implemented
     */
    public function generate(string $text, int $count = 5): array;

    public function available(): bool;
}
