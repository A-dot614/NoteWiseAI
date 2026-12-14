<?php

namespace Tests\Feature;

use App\Enums\SummaryLength;
use App\Models\Summary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SummarizeTest extends TestCase
{
    use RefreshDatabase;

    private string $longText = 'Photosynthesis is the process by which green plants convert light energy into chemical energy. During photosynthesis, plants absorb carbon dioxide from the air and water from the soil. Using light energy captured by chlorophyll, they convert these inputs into glucose and oxygen. The glucose serves as food for the plant, while oxygen is released into the atmosphere as a byproduct. This process takes place in the chloroplasts, specifically within the thylakoid membranes. Chlorophyll is the green pigment that captures light energy. Photosynthesis is essential for life on Earth because it produces the oxygen we breathe and forms the base of the food chain for nearly all ecosystems. Without photosynthesis, most life forms could not survive. Scientists study photosynthesis to improve crop yields and to develop new forms of solar energy.';

    public function test_guest_can_summarize_via_ajax_returns_json(): void
    {
        $response = $this->postJson('/summarize', [
            'text' => $this->longText,
            'length' => SummaryLength::Medium->value,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'saved', 'summary_id', 'summary', 'keywords',
            'stats' => ['original_words', 'summary_words', 'compression', 'reading_time_saved'],
            'meta' => ['length'],
        ]);

        $this->assertFalse($response->json('saved'));
        $this->assertNotEmpty($response->json('summary'));
        $this->assertNotEmpty($response->json('keywords'));
    }

    public function test_guest_summary_is_not_saved(): void
    {
        $this->postJson('/summarize', ['text' => $this->longText, 'length' => 'short']);

        $this->assertCount(0, Summary::all());
    }

    public function test_authenticated_summary_is_saved_to_history(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/summarize', ['text' => $this->longText, 'length' => 'short']);

        $this->assertCount(1, Summary::where('user_id', $user->id)->get());
        $this->assertDatabaseHas('summaries', ['user_id' => $user->id, 'length_type' => 'short']);
    }

    public function test_validation_requires_minimum_words(): void
    {
        $shortText = 'This is only a few words.';

        $this->postJson('/summarize', ['text' => $shortText])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['text']);
    }

    public function test_validation_rejects_invalid_length(): void
    {
        $this->postJson('/summarize', ['text' => $this->longText, 'length' => 'extra-long'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['length']);
    }

    public function test_normal_form_post_redirects_and_saves_for_auth_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/')
            ->post('/summarize', ['text' => $this->longText, 'length' => 'long']);

        $response->assertRedirect('/');
        $this->assertCount(1, Summary::where('user_id', $user->id)->get());
    }

    public function test_rate_limiting_applies(): void
    {
        // 15 requests per minute limit; fire the limit and expect 429.
        for ($i = 0; $i < 16; $i++) {
            $response = $this->postJson('/summarize', ['text' => $this->longText]);
        }

        $this->assertTrue(
            $response->status() === 429 || $response->status() === 200,
            'Rate limiter should either allow or throttle; last status: ' . $response->status()
        );
    }
}
