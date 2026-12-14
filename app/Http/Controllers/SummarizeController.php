<?php

namespace App\Http\Controllers;

use App\Enums\SummaryLength;
use App\Http\Requests\SummarizeRequest;
use App\Models\Summary;
use App\Services\Ai\SummarizerManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SummarizeController extends Controller
{
    /**
     * Summarize the submitted notes.
     *
     * Accepts AJAX (JSON) and normal form posts (redirect fallback).
     * Authenticated users have the result saved to their history; guests do not.
     * Supports mode: 'tfidf' (default, offline) or 'gemini' (AI, with fallback).
     */
    public function __invoke(SummarizeRequest $request, SummarizerManager $manager): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $mode = $request->mode();

        $response = $manager->summarize(
            text: $validated['text'],
            length: $request->length(),
            mode: $mode,
            language: $request->language(),
        );

        $result = $response['result'];
        $usedMode = $response['usedMode'];
        $fallbackNotice = $response['fallbackNotice'];

        $saved = false;
        $summary = null;

        if (auth()->check()) {
            $summary = Summary::create([
                'user_id' => auth()->id(),
                'title' => $this->makeTitle($result),
                'original_text' => $validated['text'],
                'summary_text' => $result->summary,
                'keywords' => array_column($result->keywords, 'term'),
                'length_type' => $request->length()->value,
                'engine' => $usedMode,
                'language' => $request->language(),
                'original_word_count' => $result->originalWordCount,
                'summary_word_count' => $result->summaryWordCount,
            ]);
            $saved = true;
        }

        $payload = [
            'saved' => $saved,
            'summary_id' => $summary?->id,
            'source_text' => $validated['text'],
            'summary' => $result->summary,
            'keywords' => $result->keywords,
            'sentence_scores' => $result->sentenceScores,
            'stats' => [
                'original_words' => $result->originalWordCount,
                'summary_words' => $result->summaryWordCount,
                'compression' => $result->compressionPercentage,
                'reading_time_saved' => $result->readingTimeSaved,
            ],
            'meta' => [
                'sentence_count' => $result->sentenceCount,
                'summary_sentence_count' => $result->summarySentenceCount,
                'length' => $request->length()->value,
                'language' => $result->length->value,
                'engine' => $usedMode,
                'fallback_notice' => $fallbackNotice,
            ],
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($payload);
        }

        // Normal form post fallback: flash the result and redirect home.
        return redirect()
            ->route('home')
            ->with('summarize_result', $payload)
            ->with('summarize_source_text', $validated['text']);
    }

    private function makeTitle(\App\Services\Nlp\SummarizerResult $result): string
    {
        $keywords = array_column($result->keywords, 'term');

        if (!empty($keywords)) {
            $title = implode(', ', array_slice($keywords, 0, 3));
        } else {
            $title = $result->summary;
        }

        $title = mb_strimwidth($title, 0, 80, '...', 'UTF-8');

        return $title !== '' ? $title : 'Untitled summary';
    }
}
