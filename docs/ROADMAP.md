# NoteWise Roadmap

This document describes the planned extension points and how to implement each future feature. All of them are prepared as **swappable service contracts** so you can add them without touching the existing controllers.

---

## 1. PDF Upload / Document Text Extraction

### Goal
Let users upload a PDF (or other document) and summarize its extracted text instead of pasting manually.

### Existing placeholder
- `App\Contracts\DocumentExtractorInterface` — defines `extract(string $filePath): string` and `available(): bool`.
- Disabled "Upload document" button in the UI (see `resources/views/layouts/notewise.blade.php` and the summarizer cards).

### How to implement
1. Install a PDF parser, e.g. `composer require smalot/pdfparser` or `spatie/laravel-pdf-parser`.
2. Create `App\Services\DocumentExtractors\PdfDocumentExtractor` implementing `DocumentExtractorInterface`.
   ```php
   public function extract(string $filePath): string
   {
       // use the PDF library to read $filePath and return plain text
   }
   public function available(): bool { return true; }
   ```
3. Bind it in a service provider as a singleton:
   ```php
   $this->app->singleton(DocumentExtractorInterface::class, PdfDocumentExtractor::class);
   ```
4. Add a file input to the summarizer form, POST the upload to a new controller method, extract the text, then run it through `SummarizerInterface`.
5. Enable the upload button and wire the JavaScript to send the file.

---

## 2. Urdu Language Support

### Goal
Summarize Urdu notes with correct tokenization, stopwords, and right-to-left layout.

### Existing placeholder
- `resources/nlp/stopwords/en.php` exists; dropping in `resources/nlp/stopwords/ur.php` enables Urdu stopwords.
- `StopWords::load($language)` falls back to English when a file is missing, then to an empty list.
- `SummarizerService::supports('ur')` checks for `resources/nlp/stopwords/ur.php`.
- The `summaries.language` column and RTL-ready CSS classes are in place.

### How to implement
1. Create `resources/nlp/stopwords/ur.php` returning a plain array of Urdu stopwords.
2. The `WordTokenizer` already uses `[\p{L}\p{M}]+/u`, which handles Urdu/Arabic script and combining marks.
3. Pass `language => 'ur'` from the UI (add a language selector) to `SummarizerService::summarize()`.
4. Add `dir="rtl"` and Urdu-appropriate fonts to the `<html>`/body when language is Urdu (RTL-ready CSS classes already exist in the layout).
5. Optionally register an Urdu-specific sentence tokenizer if abbreviation handling differs.

---

## 3. MCQ Generation

### Goal
Generate multiple-choice questions from a summary or note.

### Existing placeholder
- `App\Contracts\McqGeneratorInterface` — defines `generate(string $text, int $count = 5): array` and `available(): bool`.
- Not bound in the container; calling it throws "not yet implemented".

### How to implement
1. Create `App\Services\Mcq\McqGenerator` implementing `McqGeneratorInterface`.
   - Split text into sentences, use the TF-IDF service to pick key sentences as question sources.
   - Generate a question + 3 distractors + 1 correct answer per item.
2. Bind it:
   ```php
   $this->app->singleton(McqGeneratorInterface::class, McqGenerator::class);
   ```
3. Add a "Generate MCQs" button on the summary detail view that calls a new controller method injecting `McqGeneratorInterface`.
4. Guard the button/UI behind `$generator->available()` so it only shows when implemented.

---

## 4. Flashcard Generation

### Goal
Generate front/back flashcards from a summary.

### Existing placeholder
- `App\Contracts\FlashcardGeneratorInterface` — defines `generate(string $text, int $count = 10): array` and `available(): bool`.

### How to implement
1. Create `App\Services\Flashcards\FlashcardGenerator` implementing `FlashcardGeneratorInterface`.
   - Turn definition-like sentences ("X is defined as ...") into flashcards.
2. Bind it as a singleton in a service provider.
3. Add a "Generate Flashcards" action on the summary detail view.
4. Guard behind `available()`.

---

## Common pattern for all future generators

Each generator follows the same contract shape:

```php
interface SomeGeneratorInterface
{
    public function generate(string $text, int $count = 5): array;
    public function available(): bool;
}
```

1. Write the implementation class.
2. Bind it in `App\Providers\NlpServiceProvider` (or a new provider) as a singleton.
3. Inject it into a controller and call it only when `available()` returns true.
4. Add UI buttons that are hidden/disabled until `available()` is true.

---

## Order of effort (suggested)

1. Urdu stopwords (`ur.php`) — smallest, highest impact for multilingual support.
2. PDF upload — requires a parser library + file handling.
3. MCQs — build on top of the existing TF-IDF sentence scoring.
4. Flashcards — simplest generation, good for the "study" use case.
