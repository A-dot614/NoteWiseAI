<?php

namespace Tests\Feature;

use App\Models\Summary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_history_requires_authentication(): void
    {
        $this->get('/history')->assertRedirect('/login');
    }

    public function test_user_sees_only_their_own_summaries(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        Summary::factory()->count(3)->create(['user_id' => $owner->id]);
        Summary::factory()->count(2)->create(['user_id' => $other->id]);

        $response = $this->actingAs($owner)->get('/history');

        $response->assertStatus(200);
        $response->assertSee($owner->summaries->first()->title);
        $this->assertCount(3, $response->viewData('summaries'));
    }

    public function test_user_cannot_view_another_users_summary(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $summary = Summary::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner)
            ->get('/history/'.$summary->id)
            ->assertStatus(403);
    }

    public function test_user_cannot_delete_another_users_summary(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $summary = Summary::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner)
            ->delete('/history/'.$summary->id)
            ->assertStatus(403);

        $this->assertDatabaseHas('summaries', ['id' => $summary->id]);
    }

    public function test_user_can_delete_own_summary(): void
    {
        $user = User::factory()->create();
        $summary = Summary::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete('/history/'.$summary->id)
            ->assertRedirect('/history')
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('summaries', ['id' => $summary->id]);
    }

    public function test_download_supported_formats_for_owner(): void
    {
        $user = User::factory()->create();
        $summary = Summary::factory()->create([
            'user_id' => $user->id,
            'summary_text' => 'This is the summary text.',
            'keywords' => ['photosynthesis', 'chlorophyll'],
        ]);

        foreach (['txt', 'md', 'pdf'] as $format) {
            $response = $this->actingAs($user)
                ->get("/summaries/{$summary->id}/download/{$format}");

            $response->assertStatus(200);
            $response->assertHeaderContains('Content-Disposition', 'attachment');
        }
    }

    public function test_user_cannot_download_another_users_summary(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $summary = Summary::factory()->create(['user_id' => $other->id]);

        $this->actingAs($owner)
            ->get("/summaries/{$summary->id}/download/txt")
            ->assertStatus(403);
    }

    public function test_pdf_download_returns_a_valid_pdf_document(): void
    {
        $user = User::factory()->create();
        $summary = Summary::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->get("/summaries/{$summary->id}/download/pdf");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_guest_can_download_a_generated_result(): void
    {
        $response = $this->post('/download', [
            'text' => 'Some original notes text here about biology and cells.',
            'summary' => 'Biology and cells summary.',
            'keywords' => json_encode(['biology', 'cells']),
            'length' => 'short',
            'format' => 'txt',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename="notewise-summary-guest.txt"');
        $response->assertSee('Biology and cells summary.');
    }

    public function test_guest_download_accepts_scored_keyword_objects(): void
    {
        $response = $this->post('/download', [
            'text' => 'Some original notes text here about biology and cells.',
            'summary' => 'Biology and cells summary.',
            'keywords' => json_encode([
                ['term' => 'biology', 'score' => 0.82],
                ['term' => 'cells', 'score' => 0.51],
            ]),
            'length' => 'short',
            'format' => 'md',
        ]);

        $response->assertStatus(200);
        $response->assertSee('`biology`');
        $response->assertSee('`cells`');
    }
}
