<?php

namespace Database\Factories;

use App\Models\PBQ;
use App\Models\PBQAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PBQAttempt>
 */
class PBQAttemptFactory extends Factory
{
    protected $model = PBQAttempt::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'pbq_id' => PBQ::factory(),
            'status' => 'in_progress',
            'mode' => 'practice',
            'current_step' => 0,
            'time_remaining' => null,
            'answers' => [],
            'result' => null,
            'score' => null,
            'total' => null,
            'correct' => null,
            'incorrect' => null,
            'component_details' => [],
            'started_at' => now(),
            'submitted_at' => null,
            'graded_at' => null,
            'reviewed_at' => null,
            'expires_at' => now()->addHour(),
            'last_saved_at' => now(),
        ];
    }

    /**
     * Indicate that the attempt is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
        ]);
    }

    /**
     * Indicate that the attempt is submitted.
     */
    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    /**
     * Indicate that the attempt is graded.
     */
    public function graded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'graded',
            'submitted_at' => now(),
            'graded_at' => now()->addMinutes(5),
            'score' => 85,
            'total' => 100,
            'correct' => 85,
            'incorrect' => 15,
        ]);
    }

    /**
     * Indicate that the attempt is in exam mode.
     */
    public function examMode(): static
    {
        return $this->state(fn (array $attributes) => [
            'mode' => 'exam',
        ]);
    }

    /**
     * Indicate that the attempt has answers.
     */
    public function withAnswers(array $answers): static
    {
        return $this->state(fn (array $attributes) => [
            'answers' => $answers,
            'last_saved_at' => now(),
        ]);
    }

    /**
     * Indicate that the attempt has a completed score result.
     */
    public function withResult(array $result): static
    {
        return $this->state(fn (array $attributes) => [
            'result' => $result,
            'score' => $result['score'] ?? null,
            'total' => $result['total'] ?? null,
            'correct' => $result['correct'] ?? null,
            'incorrect' => $result['incorrect'] ?? null,
            'component_details' => $result['details'] ?? [],
        ]);
    }
}
