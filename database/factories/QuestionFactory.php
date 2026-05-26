<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\QuestionType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'hash' => fake()->unique()->sha256(),
            'type_id' => QuestionType::factory(),
            'content' => fake()->sentence(12).'?',
            'options' => ['Option A', 'Option B', 'Option C', 'Option D'],
            'correct_options' => ['Option A'],
            'justifications' => null,
            'settings' => null,
            'status' => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft']);
    }

    public function retired(): static
    {
        return $this->state(fn () => ['status' => 'retired']);
    }
}
