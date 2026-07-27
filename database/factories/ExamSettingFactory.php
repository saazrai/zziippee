<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\ExamSetting;
use App\Models\ExamType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamSetting>
 */
class ExamSettingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = ExamSetting::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'exam_type_id' => ExamType::factory(),
            'question_count' => fake()->numberBetween(50, 150),
            'duration_minutes' => fake()->numberBetween(60, 240),
            'passing_percentage' => fake()->numberBetween(60, 80),
            'max_attempts' => fake()->numberBetween(1, 5),
            'cooldown_minutes' => 0,
            'randomize_questions' => true,
            'randomize_answers' => true,
            'show_results' => true,
            'show_correct_answers' => false,
            'allow_review' => true,
            'available_from' => null,
            'available_until' => null,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
