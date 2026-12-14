<?php

namespace Database\Factories;

use App\Enums\SummaryLength;
use App\Models\Summary;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SummaryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Summary>
     */
    protected $model = Summary::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $original = $this->faker->paragraphs(rand(3, 6), true);
        $summary = implode(' ', $this->faker->sentences(rand(1, 3)));

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(rand(4, 8)),
            'original_text' => $original,
            'summary_text' => $summary,
            'keywords' => $this->faker->randomElements(
                ['photosynthesis', 'machine learning', 'cellular respiration', 'Newton', 'quantum'],
                rand(2, 4)
            ),
            'length_type' => $this->faker->randomElement(SummaryLength::cases())->value,
            'language' => 'en',
            'original_word_count' => str_word_count($original),
            'summary_word_count' => str_word_count($summary),
        ];
    }
}
