<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MinWords implements ValidationRule
{
    public function __construct(
        public int $min = 50,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail(__('The :attribute must be a string.'));

            return;
        }

        $wordCount = str_word_count($value);

        if ($wordCount < $this->min) {
            $fail(__('The :attribute must contain at least :min words (currently :count).', [
                'min' => $this->min,
                'count' => $wordCount,
            ]));
        }
    }
}
