<?php

namespace Tests\Unit;

use App\Enums\SummaryLength;
use App\Services\Nlp\SummarizerService;
use Tests\TestCase;

class SummarizerServiceTest extends TestCase
{
    private SummarizerService $summarizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->summarizer = app(SummarizerService::class);
    }

    public function test_produces_shorter_summary_for_short_length(): void
    {
        $text = $this->longText();

        $short = $this->summarizer->summarize($text, SummaryLength::Short);
        $medium = $this->summarizer->summarize($text, SummaryLength::Medium);
        $long = $this->summarizer->summarize($text, SummaryLength::Long);

        // assertLessThanOrEqual($expected, $actual): assert short <= medium <= long.
        $this->assertLessThanOrEqual($medium->summarySentenceCount, $short->summarySentenceCount);
        $this->assertLessThanOrEqual($long->summarySentenceCount, $medium->summarySentenceCount);
        $this->assertGreaterThanOrEqual(2, $short->summarySentenceCount);
    }

    public function test_keeps_summary_sentences_in_original_order(): void
    {
        $text = 'First sentence about apples. Second sentence about bananas. Third sentence about cherries. Fourth sentence about dates. Fifth sentence about elderberries.';

        $result = $this->summarizer->summarize($text, SummaryLength::Medium);

        $summary = $result->summary;
        $positions = [];
        foreach (['First', 'Second', 'Third', 'Fourth', 'Fifth'] as $marker) {
            $pos = stripos($summary, $marker);
            if ($pos !== false) {
                $positions[$marker] = $pos;
            }
        }

        $orderedMarkers = array_keys($positions);
        asort($positions);

        $this->assertSame($orderedMarkers, array_keys($positions));
    }

    public function test_minimum_two_sentences(): void
    {
        $text = 'One. Two. Three. Four. Five. Six. Seven. Eight. Nine. Ten.';

        $result = $this->summarizer->summarize($text, SummaryLength::Short);

        // 10 sentences * 20% = 2, minimum is 2.
        $this->assertGreaterThanOrEqual(2, $result->summarySentenceCount);
    }

    public function test_single_sentence_is_returned_as_is(): void
    {
        $result = $this->summarizer->summarize('Only one sentence here.', SummaryLength::Short);

        $this->assertSame('Only one sentence here.', $result->summary);
        $this->assertSame(1, $result->summarySentenceCount);
    }

    public function test_returns_stats_and_keywords(): void
    {
        $text = $this->longText();

        $result = $this->summarizer->summarize($text, SummaryLength::Medium);

        $this->assertIsInt($result->originalWordCount);
        $this->assertIsInt($result->summaryWordCount);
        $this->assertIsFloat($result->compressionPercentage);
        $this->assertIsFloat($result->readingTimeSaved);
        $this->assertNotEmpty($result->keywords);
        $this->assertLessThanOrEqual(12, count($result->keywords));
    }

    public function test_handles_only_stopwords_gracefully(): void
    {
        $result = $this->summarizer->summarize('the and is a of to in it you that he was for on are', SummaryLength::Short);

        $this->assertIsString($result->summary);
    }

    public function test_supports_english_by_default(): void
    {
        $this->assertTrue($this->summarizer->supports('en'));
    }

    private function longText(): string
    {
        return implode(' ', [
            'Photosynthesis is the process by which green plants convert light energy into chemical energy.',
            'During photosynthesis, plants absorb carbon dioxide from the air and water from the soil.',
            'Using light energy captured by chlorophyll, they convert these inputs into glucose and oxygen.',
            'The glucose serves as food for the plant, while oxygen is released into the atmosphere.',
            'This process takes place in the chloroplasts within the thylakoid membranes.',
            'Chlorophyll is the green pigment that captures light energy.',
            'Photosynthesis is essential for life on Earth because it produces the oxygen we breathe.',
            'It also forms the base of the food chain for nearly all ecosystems.',
            'Without photosynthesis, most life forms could not survive.',
            'Scientists study photosynthesis to improve crop yields and energy production.',
        ]);
    }
}
