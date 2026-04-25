<?php

namespace Database\Factories;

use App\Models\PBQ;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PBQ>
 */
class PBQFactory extends Factory
{
    protected $model = PBQ::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $components = [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Enter your answer',
                'position' => ['x' => 10, 'y' => 10, 'width' => 200, 'height' => 40],
                'correct_answers' => ['correct_answer'],
                'scorable' => true,
            ],
        ];

        return [
            'pbq_id' => (string) Str::uuid(),
            'slug' => 'pbq-'.fake()->unique()->numberBetween(1, 999999),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'instructions' => '<p>Please complete all components.</p>',
            'background_image' => 'storage/pbq/backgrounds/test.png',
            'background_containers' => [
                'use_percentage' => true,
                'width' => 800,
                'height' => 600,
            ],
            'scenario' => [
                'title' => 'Scenario Title',
                'text' => 'This is the scenario description.',
                'footer_note' => 'Footer note',
            ],
            'options' => [
                ['id' => 'opt_1', 'label' => 'Option 1'],
                ['id' => 'opt_2', 'label' => 'Option 2'],
            ],
            'constraints' => [
                'max_answers' => 5,
                'min_answers' => 1,
            ],
            'components' => $components,
            'scoring' => [
                'per_component_correct' => 10,
                'passing_score' => 70,
            ],
            'metadata' => [
                'tags' => ['test', 'pbq'],
                'difficulty' => 'medium',
            ],
            'status' => 'draft',
            'is_published' => false,
        ];
    }

    /**
     * Indicate that the PBQ is published and active.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'is_published' => true,
        ]);
    }

    /**
     * Indicate that the PBQ is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'archived',
            'is_published' => false,
        ]);
    }

    /**
     * Indicate that the PBQ is in draft status.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'is_published' => false,
        ]);
    }
}
