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

        if (! in_array($format, ['txt', 'md', 'pdf'], true)) {
            abort(404);
        }

        $filename = 'notewise-summary-'.$summary->id.'.'.$format;

        if ($format === 'pdf') {
            return $this->pdfResponse($this->pdfHtml([
                'title' => $summary->title,
                'summary' => $summary->summary_text,
                'keywords' => $this->keywordTerms((array) $summary->keywords),
                'length' => $summary->length_type,
                'created' => $summary->created_at->toFormattedDateString(),
                'original_words' => $summary->original_word_count,
                'summary_words' => $summary->summary_word_count,
                'compression' => $summary->compressionPercentage(),
                'reading_time_saved' => $summary->readingTimeSaved(),
            ]), $filename);
        }

        $content = $this->buildContent($summary, $format);

        return response($content)
            ->header('Content-Type', $format === 'md' ? 'text/markdown; charset=utf-8' : 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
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
        $keywords = $this->keywordTerms(
            is_array($keywordsInput)
                ? $keywordsInput
                : (is_string($keywordsInput) ? (json_decode($keywordsInput, true) ?? []) : [])
        );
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

        $filename = 'notewise-summary-guest.'.$format;

        if ($format === 'pdf') {
            $originalWords = (int) $summaryModel->original_word_count;
            $summaryWords = (int) $summaryModel->summary_word_count;

            return $this->pdfResponse($this->pdfHtml([
                'title' => $summaryModel->title,
                'summary' => $summaryModel->summary_text,
                'keywords' => $this->keywordTerms((array) $summaryModel->keywords),
                'length' => $summaryModel->length_type,
                'created' => $summaryModel->created_at->toFormattedDateString(),
                'original_words' => $originalWords,
                'summary_words' => $summaryWords,
                'compression' => $originalWords > 0 ? round((1 - $summaryWords / $originalWords) * 100, 1) : 0,
                'reading_time_saved' => round(max(0, $originalWords - $summaryWords) / 200, 1),
            ]), $filename);
        }

        $content = $this->buildContentFromObject($summaryModel, $format);

        return response($content)
            ->header('Content-Type', $format === 'md' ? 'text/markdown; charset=utf-8' : 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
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
        $lines[] = 'NoteWise — Summary';
        $lines[] = "Title: {$summary->title}";
        $lines[] = 'Length: '.ucfirst($summary->length_type);
        $lines[] = 'Created: '.$summary->created_at->toFormattedDateString();
        $lines[] = "Original words: {$summary->original_word_count}";
        $lines[] = "Summary words: {$summary->summary_word_count}";
        $lines[] = "Compression: {$summary->compressionPercentage()}%";
        $lines[] = "Reading time saved: {$summary->readingTimeSaved()} min";
        $lines[] = '';
        $lines[] = '--- Summary ---';
        $lines[] = $summary->summary_text;
        $lines[] = '';
        $lines[] = '--- Keywords ---';
        $lines[] = implode(', ', (array) $summary->keywords);

        return implode(PHP_EOL, $lines);
    }

    private function markdown(Summary $summary): string
    {
        $keywords = is_array($summary->keywords) ? $summary->keywords : [];

        return implode("\n", [
            '# '.$summary->title,
            '',
            '*Length: '.ucfirst($summary->length_type).'*',
            '*Created: '.$summary->created_at->toFormattedDateString().'*',
            '',
            '| Metric | Value |',
            '| --- | --- |',
            '| Original words | '.$summary->original_word_count.' |',
            '| Summary words | '.$summary->summary_word_count.' |',
            '| Compression | '.$summary->compressionPercentage().'% |',
            '| Reading time saved | '.$summary->readingTimeSaved().' min |',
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
        $lines[] = 'NoteWise — Summary (Guest)';
        $lines[] = "Title: {$summary->title}";
        $lines[] = 'Length: '.ucfirst($summary->length_type);
        $lines[] = "Original words: {$summary->original_word_count}";
        $lines[] = "Summary words: {$summary->summary_word_count}";
        $lines[] = '';
        $lines[] = '--- Summary ---';
        $lines[] = $summary->summary_text;
        $lines[] = '';
        $lines[] = '--- Keywords ---';
        $lines[] = implode(', ', (array) $summary->keywords);

        return implode(PHP_EOL, $lines);
    }

    private function markdownFromObject(object $summary): string
    {
        $keywords = is_array($summary->keywords) ? $summary->keywords : [];

        return implode("\n", [
            '# '.$summary->title,
            '',
            '*Length: '.ucfirst($summary->length_type).'*',
            '',
            '| Metric | Value |',
            '| --- | --- |',
            '| Original words | '.$summary->original_word_count.' |',
            '| Summary words | '.$summary->summary_word_count.' |',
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
        if (! empty($keywords)) {
            $title = implode(', ', array_slice($keywords, 0, 3));
        } else {
            $title = mb_strimwidth($summary, 0, 60, '...', 'UTF-8');
        }

        return mb_strimwidth($title, 0, 80, '...', 'UTF-8');
    }

    /**
     * Normalise a keyword payload into plain strings.
     *
     * The AJAX result sends keywords as [{term, score}], while stored
     * summaries keep plain strings, so accept both shapes.
     *
     * @return array<int, string>
     */
    private function keywordTerms(array $keywords): array
    {
        $terms = [];

        foreach ($keywords as $keyword) {
            if (is_array($keyword)) {
                $keyword = $keyword['term'] ?? '';
            }

            if (is_string($keyword) && trim($keyword) !== '') {
                $terms[] = trim($keyword);
            }
        }

        return array_values(array_unique($terms));
    }

    private function pdfResponse(string $html, string $filename): Response|RedirectResponse
    {
        try {
            $pdf = Pdf::loadHtml($html)->setPaper('A4', 'portrait');

            return response($pdf->output())
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
        } catch (\Throwable $e) {
            // dompdf can fail in headless/missing-font environments. Fall back to plain text.
            return response($html)
                ->header('Content-Type', 'text/plain; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="'.str_replace('.pdf', '.txt', $filename).'"');
        }
    }

    /**
     * Branded HTML used when rendering a summary as a PDF via dompdf.
     *
     * @param  array{title: string, summary: string, keywords: array<int, string>, length: string, created: string, original_words: int, summary_words: int, compression: float|int, reading_time_saved: float}  $data
     */
    private function pdfHtml(array $data): string
    {
        $title = e($data['title']);
        $summary = nl2br(e($data['summary']));
        $length = e(ucfirst((string) $data['length']));
        $created = e($data['created']);

        $chips = array_map(
            fn (string $keyword): string => '<span class="chip">'.e($keyword).'</span>',
            $data['keywords']
        );
        $keywords = $chips ? implode(' ', $chips) : '<span class="muted">No keywords extracted.</span>';

        $stats = [
            ['Original words', number_format((int) $data['original_words'])],
            ['Summary words', number_format((int) $data['summary_words'])],
            ['Compression', $data['compression'].'%'],
            ['Reading time saved', $data['reading_time_saved'].' min'],
        ];

        $statCells = '';
        foreach ($stats as [$label, $value]) {
            $statCells .= '<td><div class="stat-label">'.e($label).'</div>'
                .'<div class="stat-value">'.e((string) $value).'</div></td>';
        }

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  @page { margin: 34px 38px 42px; }
  * { box-sizing: border-box; }
  body { font-family: "DejaVu Sans", sans-serif; color: #23263b; font-size: 11px; line-height: 1.55; margin: 0; }
  .masthead { background-color: #000033; color: #ffffff; padding: 20px 24px; border-radius: 6px; }
  .mark { display: inline-block; width: 26px; height: 26px; background-color: #1e59ff; border-radius: 6px; color: #ffffff; text-align: center; font-weight: bold; font-size: 15px; line-height: 26px; }
  .wordmark { font-size: 16px; font-weight: bold; letter-spacing: -0.3px; vertical-align: middle; margin-left: 6px; }
  .eyebrow { color: #76a0ff; text-transform: uppercase; letter-spacing: 1.6px; font-size: 8px; font-weight: bold; margin-top: 8px; }
  h1 { font-size: 20px; line-height: 1.25; margin: 22px 0 4px; color: #1f2937; }
  .meta { color: #484c7a; font-size: 10px; }
  table.stats { width: 100%; border-collapse: separate; border-spacing: 6px; margin: 16px -6px 4px; }
  table.stats td { width: 25%; background-color: #f5f5fa; border: 1px solid #d6d6e7; border-radius: 4px; padding: 8px 10px; vertical-align: top; }
  .stat-label { color: #484c7a; text-transform: uppercase; letter-spacing: 0.8px; font-size: 7px; font-weight: bold; }
  .stat-value { color: #1f2937; font-size: 14px; font-weight: bold; margin-top: 2px; }
  h2 { font-size: 10px; text-transform: uppercase; letter-spacing: 0.9px; color: #484c7a; margin: 20px 0 6px; }
  .summary { border-left: 2px solid #1e59ff; padding: 2px 0 2px 14px; font-size: 11px; color: #23263b; }
  .chip { display: inline-block; border: 1px solid #d6d6e7; background-color: #f5f5fa; border-radius: 4px; padding: 2px 7px; margin: 0 4px 4px 0; font-size: 9px; color: #23263b; }
  .muted { color: #484c7a; }
  .footer { margin-top: 28px; border-top: 1px solid #d6d6e7; padding-top: 8px; color: #9698c3; font-size: 8px; }
</style>
</head>
<body>
  <div class="masthead">
    <span class="mark">N</span><span class="wordmark">NoteWise</span>
    <div class="eyebrow">Study summary</div>
  </div>

  <h1>{$title}</h1>
  <div class="meta">{$length} length &middot; {$created}</div>

  <table class="stats"><tr>{$statCells}</tr></table>

  <h2>Summary</h2>
  <div class="summary">{$summary}</div>

  <h2>Keywords</h2>
  <div>{$keywords}</div>

  <div class="footer">Generated by NoteWise &middot; TF-IDF summarization runs entirely in PHP.</div>
</body>
</html>
HTML;
    }
}
