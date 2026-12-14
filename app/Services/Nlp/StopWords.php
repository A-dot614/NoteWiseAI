<?php

declare(strict_types=1);

namespace App\Services\Nlp;

/**
 * Loads language-specific stopword lists.
 *
 * Stopword lists live in `resources/nlp/stopwords/{language}.php` and must
 * return a plain array of stopword strings. Dropping in a `ur.php` file enables
 * Urdu support without changing this class.
 */
class StopWords
{
    private array $words = [];

    public function __construct(private string $language = 'en')
    {
        $this->load($language);
    }

    public function load(string $language): void
    {
        $this->language = $language;
        $path = resource_path('nlp/stopwords/' . $language . '.php');

        if (!file_exists($path)) {
            // Fall back to English when available so the app never hard-fails.
            $fallback = resource_path('nlp/stopwords/en.php');
            $path = file_exists($fallback) ? $fallback : '';
        }

        $this->words = $path !== '' && file_exists($path)
            ? array_flip(array_map('mb_strtolower', (array) require $path, ['UTF-8']))
            : [];
    }

    public function isStopword(string $word): bool
    {
        return isset($this->words[mb_strtolower($word, 'UTF-8')]);
    }

    /**
     * Remove stopwords from a list of tokens, preserving order.
     *
     * @return list<string>
     */
    public function filter(array $words): array
    {
        return array_values(array_filter($words, function (string $w): bool {
            return !$this->isStopword($w);
        }));
    }

    /**
     * @return list<string>
     */
    public function all(): array
    {
        return array_keys($this->words);
    }

    public function language(): string
    {
        return $this->language;
    }
}
