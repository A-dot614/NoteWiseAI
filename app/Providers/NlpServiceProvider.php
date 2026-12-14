<?php

namespace App\Providers;

use App\Services\Ai\GeminiSummarizer;
use App\Services\Ai\SummarizerManager;
use App\Services\Nlp\KeywordExtractor;
use App\Services\Nlp\SentenceScorer;
use App\Services\Nlp\SentenceTokenizer;
use App\Services\Nlp\SummarizerInterface;
use App\Services\Nlp\SummarizerService;
use App\Services\Nlp\TextCleaner;
use App\Services\Nlp\TfIdfCalculator;
use Illuminate\Support\ServiceProvider;

class NlpServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Core NLP pipeline (each is individually resolvable and testable).
        $this->app->singleton(TextCleaner::class, fn () => new TextCleaner());
        $this->app->singleton(SentenceTokenizer::class, fn () => new SentenceTokenizer());
        $this->app->singleton(TfIdfCalculator::class, fn () => new TfIdfCalculator());
        $this->app->singleton(SentenceScorer::class, fn () => new SentenceScorer());
        $this->app->singleton(KeywordExtractor::class, fn () => new KeywordExtractor());

        // The TF-IDF implementation of the swappable summarization contract.
        $this->app->singleton(SummarizerInterface::class, function ($app) {
            return new SummarizerService(
                cleaner: $app->make(TextCleaner::class),
                sentenceTokenizer: $app->make(SentenceTokenizer::class),
                tfIdfCalculator: $app->make(TfIdfCalculator::class),
                sentenceScorer: $app->make(SentenceScorer::class),
                keywordExtractor: $app->make(KeywordExtractor::class),
            );
        });

        // Gemini summarizer (Laravel AI SDK).
        $this->app->singleton(GeminiSummarizer::class, fn () => new GeminiSummarizer());

        // Manager that picks the engine and handles fallback.
        $this->app->singleton(SummarizerManager::class, function ($app) {
            return new SummarizerManager(
                tfidf: $app->make(SummarizerInterface::class),
                gemini: $app->make(GeminiSummarizer::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
