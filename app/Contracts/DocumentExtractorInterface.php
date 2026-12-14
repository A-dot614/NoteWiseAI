<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Placeholder for future PDF / document text extraction.
 *
 * When real file upload is implemented, bind an implementation (e.g. using
 * spatie/laravel-pdf-parser or similar) in a service provider and wire the
 * disabled "Upload document" button on the UI.
 */
interface DocumentExtractorInterface
{
    /**
     * Extract plain text from an uploaded document file.
     *
     * @throws \Exception when extraction is not yet implemented
     */
    public function extract(string $filePath): string;

    /**
     * Whether this implementation is available/enabled.
     */
    public function available(): bool;
}
