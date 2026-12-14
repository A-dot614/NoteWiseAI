<?php

namespace App\Http\Controllers;

use App\Models\Summary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DownloadController extends Controller
{
    /**
     * Download a saved summary (owner only).
     *
     * Supported formats: txt, md, pdf.
     */
    public function __invoke(Request $request, Summary $summary, string $format): Response|RedirectResponse
    {
        Gate::authorize('download', $summary);
        $format = strtolower($format);

        if (!in_array($format, ['txt', 'md', 'pdf'], true)) {
            abort(404);
        }

        $filename = 'notewise-summary-' . $summary->id . '.' . $format;
        $content = $this->buildContent($summary, $format);

        if ($format === 'pdf') {
            return $this->pdfResponse($content, $filename);
        }

        return response($content)
            ->header('Content-Type', $format === 'md' ? 'text/markdown; charset=utf-8' : 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Generate a download for a guest result (not saved).
     *
     * Expected inputs: text, summary, keywords (json/array), length, format.
     */
    public function guest(Request $request): Response|RedirectResponse
    {
        $request->validate([
            'text' => ['required', 'string', 'max:20000'],
            'summary' => ['required', 'string'],
            'keywords' => ['sometimes'],
            'length' => ['sometimes', 'string'],
            'format' => ['sometimes', 'string', 'in:txt,md,pdf'],
        ]);

        $format = strtolower($request->string('format', 'txt'));
        $keywordsInput = $request->input('keywords');
        $keywords = is_array($keywordsInput)
            ? $keywordsInput
            : (is_string($keywordsInput) ? (json_decode($keywordsInput, true) ?? []) : []);
        $title = $this->guestTitle($keywords, $request->input('summary'));

        $summaryModel = (object) [
            'id' => 'guest',
            'title' => $title,
            'original_text' => $request->input('text'),
            'summary_text' => $request->input('summary'),
            'keywords' => $keywords,
            'length_type' => $request->string('length', 'medium'),
            'created_at' => now(),
            'original_word_count' => str_word_count($request->input('text')),
            'summary_word_count' => str_word_count($request->input('summary')),
        ];

        $content = $this->buildContentFromObject($summaryModel, $format);
        $filename = 'notewise-summary-guest.' . $format;

        if ($format === 'pdf') {
            return $this->pdfResponse($content, $filename);
        }

        return response($content)
            ->header('Content-Type', $format === 'md' ? 'text/markdown; charset=utf-8' : 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function buildContent(Summary $summary, string $format): string
    {
        return match ($format) {
            'md' => $this->markdown($summary),
            default => $this->plainText($summary),
        };
    }

    private function buildContentFromObject(object $summary, string $format): string
    {
        return match ($format) {
            'md' => $this->markdownFromObject($summary),
            default => $this->plainTextFromObject($summary),
        };
    }

    private function plainText(Summary $summary): string
    {
        $lines = [];
        $lines[] = "NoteWise — Summary";
        $lines[] = "Title: {$summary->title}";
        $lines[] = "Length: " . ucfirst($summary->length_type);
        $lines[] = "Created: " . $summary->created_at->toFormattedDateString();
        $lines[] = "Original words: {$summary->original_word_count}";
        $lines[] = "Summary words: {$summary->summary_word_count}";
        $lines[] = "Compression: {$summary->compressionPercentage()}%";
        $lines[] = "Reading time saved: {$summary->readingTimeSaved()} min";
        $lines[] = '';
        $lines[] = "--- Summary ---";
        $lines[] = $summary->summary_text;
        $lines[] = '';
        $lines[] = "--- Keywords ---";
        $lines[] = implode(', ', (array) $summary->keywords);

        return implode(PHP_EOL, $lines);
    }

    private function markdown(Summary $summary): string
    {
        $keywords = is_array($summary->keywords) ? $summary->keywords : [];

        return implode("\n", [
            '# ' . $summary->title,
            '',
            '*Length: ' . ucfirst($summary->length_type) . '*',
            '*Created: ' . $summary->created_at->toFormattedDateString() . '*',
            '',
            '| Metric | Value |',
            '| --- | --- |',
            '| Original words | ' . $summary->original_word_count . ' |',
            '| Summary words | ' . $summary->summary_word_count . ' |',
            '| Compression | ' . $summary->compressionPercentage() . '% |',
            '| Reading time saved | ' . $summary->readingTimeSaved() . ' min |',
            '',
            '## Summary',
            '',
            $summary->summary_text,
            '',
            '## Keywords',
            '',
            empty($keywords) ? '_No keywords extracted._' : implode(' ', array_map(fn (string $k) => '`'.$k.'`', $keywords)),
            '',
        ]);
    }

    private function plainTextFromObject(object $summary): string
    {
        $lines = [];
        $lines[] = "NoteWise — Summary (Guest)";
        $lines[] = "Title: {$summary->title}";
        $lines[] = "Length: " . ucfirst($summary->length_type);
        $lines[] = "Original words: {$summary->original_word_count}";
        $lines[] = "Summary words: {$summary->summary_word_count}";
        $lines[] = '';
        $lines[] = "--- Summary ---";
        $lines[] = $summary->summary_text;
        $lines[] = '';
        $lines[] = "--- Keywords ---";
        $lines[] = implode(', ', (array) $summary->keywords);

        return implode(PHP_EOL, $lines);
    }

    private function markdownFromObject(object $summary): string
    {
        $keywords = is_array($summary->keywords) ? $summary->keywords : [];

        return implode("\n", [
            '# ' . $summary->title,
            '',
            '*Length: ' . ucfirst($summary->length_type) . '*',
            '',
            '| Metric | Value |',
            '| --- | --- |',
            '| Original words | ' . $summary->original_word_count . ' |',
            '| Summary words | ' . $summary->summary_word_count . ' |',
            '',
            '## Summary',
            '',
            $summary->summary_text,
            '',
            '## Keywords',
            '',
            empty($keywords) ? '_No keywords extracted._' : implode(' ', array_map(fn (string $k) => '`'.$k.'`', $keywords)),
            '',
        ]);
    }

    private function guestTitle(array $keywords, string $summary): string
    {
        if (!empty($keywords)) {
            $title = implode(', ', array_slice($keywords, 0, 3));
        } else {
            $title = mb_strimwidth($summary, 0, 60, '...', 'UTF-8');
        }

        return mb_strimwidth($title, 0, 80, '...', 'UTF-8');
    }

    private function pdfResponse(string $html, string $filename): Response|RedirectResponse
    {
        try {
            Pdf::loadHtml($html);
            Pdf::setPaper('A4', 'portrait');

            return response(Pdf::stream())
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Throwable $e) {
            // dompdf can fail in headless/missing-font environments. Fall back to plain text.
            return response($html)
                ->header('Content-Type', 'text/plain; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="' . str_replace('.pdf', '.txt', $filename) . '"');
        }
    }

    /**
     * Simple HTML wrapper used when rendering PDF via dompdf.
     */
    private function pdfHtml(string $title, string $body): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  body { font-family: system-ui, -apple-system, Segoe UI, sans-serif; line-height: 1.5; color: #1f2937; padding: 2rem; }
  h1 { font-size: 1.5rem; margin-bottom: 0.5rem; }
  .meta { color: #6b7280; font-size: 0.9rem; margin-bottom: 1.5rem; }
  .summary { white-space: pre-wrap; margin-bottom: 1.5rem; }
  .keywords { margin-top: 1.5rem; }
</style>
</head>
<body>
<h1>$title</h1>
<div class="meta">$body</div>
</body>
</html>
HTML;
    }
}
