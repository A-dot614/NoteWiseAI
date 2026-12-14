<?php

namespace Database\Seeders;

use App\Enums\SummaryLength;
use App\Models\Summary;
use App\Models\User;
use Illuminate\Database\Seeder;

class SummarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a demo user so the history UI can be explored immediately.
        $user = User::factory()->create([
            'name' => 'Demo Student',
            'email' => 'demo@notewise.local',
            'password' => bcrypt('password'),
        ]);

        $notes = [
            [
                'title' => 'Photosynthesis Basics',
                'text' => "Photosynthesis is the process by which green plants, algae, and some bacteria convert light energy into chemical energy. During photosynthesis, plants absorb carbon dioxide from the air and water from the soil. Using light energy captured by chlorophyll, they convert these inputs into glucose and oxygen. The glucose serves as food for the plant, while oxygen is released into the atmosphere as a byproduct. This process takes place in the chloroplasts, specifically within the thylakoid membranes. Photosynthesis is essential for life on Earth because it produces the oxygen we breathe and forms the base of the food chain.",
                'summary' => "Photosynthesis is the process by which green plants, algae, and some bacteria convert light energy into chemical energy. Using light energy captured by chlorophyll, they convert these inputs into glucose and oxygen. The glucose serves as food for the plant, while oxygen is released into the atmosphere as a byproduct. Photosynthesis is essential for life on Earth because it produces the oxygen we breathe and forms the base of the food chain.",
                'keywords' => ['photosynthesis', 'chlorophyll', 'glucose', 'oxygen', 'chloroplasts'],
                'length' => SummaryLength::Medium,
            ],
            [
                'title' => 'Newton\'s Laws of Motion',
                'text' => "Sir Isaac Newton formulated three fundamental laws of motion that describe the relationship between a body and the forces acting upon it. The first law, also known as the law of inertia, states that an object at rest stays at rest and an object in motion stays in motion unless acted upon by an external force. The second law defines the relationship between force, mass, and acceleration as F equals mass times acceleration. The third law states that for every action, there is an equal and opposite reaction. Together, these laws form the foundation of classical mechanics and are used to predict how objects move under various forces.",
                'summary' => "Sir Isaac Newton formulated three fundamental laws of motion that describe the relationship between a body and the forces acting upon it. The first law, also known as the law of inertia, states that an object at rest stays at rest unless acted upon by an external force. The second law defines the relationship between force, mass, and acceleration as F equals mass times acceleration. The third law states that for every action, there is an equal and opposite reaction.",
                'keywords' => ['Newton', 'motion', 'force', 'inertia', 'acceleration', 'classical mechanics'],
                'length' => SummaryLength::Short,
            ],
            [
                'title' => 'Introduction to Machine Learning',
                'text' => "Machine learning is a branch of artificial intelligence that enables systems to learn and improve from experience without being explicitly programmed. Machine learning algorithms build mathematical models based on sample data, known as training data, to make predictions or decisions without being explicitly programmed to perform the task. There are three main types of machine learning: supervised learning, unsupervised learning, and reinforcement learning. Supervised learning uses labeled data to train models, while unsupervised learning finds hidden patterns in unlabeled data. Reinforcement learning trains agents through rewards and penalties. Machine learning is widely used in image recognition, natural language processing, recommendation systems, and autonomous vehicles.",
                'summary' => "Machine learning is a branch of artificial intelligence that enables systems to learn and improve from experience without being explicitly programmed. Machine learning algorithms build mathematical models based on sample data, known as training data, to make predictions or decisions. There are three main types of machine learning: supervised learning, unsupervised learning, and reinforcement learning. Machine learning is widely used in image recognition, natural language processing, recommendation systems, and autonomous vehicles.",
                'keywords' => ['machine learning', 'artificial intelligence', 'supervised learning', 'unsupervised learning', 'reinforcement learning'],
                'length' => SummaryLength::Long,
            ],
        ];

        foreach ($notes as $note) {
            Summary::create([
                'user_id' => $user->id,
                'title' => $note['title'],
                'original_text' => $note['text'],
                'summary_text' => $note['summary'],
                'keywords' => $note['keywords'],
                'length_type' => $note['length']->value,
                'language' => 'en',
                'original_word_count' => str_word_count($note['text']),
                'summary_word_count' => str_word_count($note['summary']),
            ]);
        }

        $this->command->info('Demo summaries created for demo@notewise.local / password');
    }
}
