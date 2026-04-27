<?php

namespace Database\Factories;

use App\Models\StudyNote;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyNote>
 */
class StudyNoteFactory extends Factory
{
    protected $model = StudyNote::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'study_note_id' => (string) Str::uuid(),
            'topic_id' => Topic::factory(),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'title' => $title,
            'description' => fake()->optional()->paragraph(),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'is_active' => true,
            'sort_order' => 0,
            'tags' => [],
            'learn_objectives' => [],
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
