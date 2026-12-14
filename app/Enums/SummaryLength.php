<?php

namespace App\Enums;

/**
 * Supported summary lengths.
 *
 * Each case maps to the approximate percentage of source sentences to keep.
 */
enum SummaryLength: string
{
    case Short = 'short';
    case Medium = 'medium';
    case Long = 'long';

    /**
     * Approximate fraction of sentences to retain.
     */
    public function ratio(): float
    {
        return match ($this) {
            self::Short => 0.20,
            self::Medium => 0.35,
            self::Long => 0.50,
        };
    }

    /**
     * Human readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Short => 'Short (~20%)',
            self::Medium => 'Medium (~35%)',
            self::Long => 'Long (~50%)',
        };
    }

    /**
     * All cases as select options.
     *
     * @return array{value: string, label: string}[]
     */
    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }

    /**
     * Resolve a value from a string, defaulting to Medium.
     */
    public static function fromRequest(string $value): self
    {
        return self::tryFrom($value) ?? self::Medium;
    }
}
