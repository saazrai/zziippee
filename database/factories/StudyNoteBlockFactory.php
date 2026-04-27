<?php

namespace Database\Factories;

use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyNoteBlock>
 */
class StudyNoteBlockFactory extends Factory
{
    protected $model = StudyNoteBlock::class;

    public function definition(): array
    {
        return [
            'study_note_id' => StudyNote::factory(),
            'type' => 'text',
            'content' => ['text' => fake()->paragraph()],
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
            'difficulty_levels' => ['beginner'],
        ];
    }

    public function quiz(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'quiz',
            'content' => [
                'questions' => [
                    [
                        'text' => fake()->sentence().'?',
                        'options' => [
                            ['id' => 'a', 'text' => 'Option A'],
                            ['id' => 'b', 'text' => 'Option B'],
                            ['id' => 'c', 'text' => 'Option C'],
                        ],
                        'correct_options' => ['a'],
                        'multiple' => false,
                    ],
                ],
            ],
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
