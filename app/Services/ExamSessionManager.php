<?php

namespace App\Services;

use App\Exam\DTO\ExamState;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;

class ExamSessionManager
{
    public function __construct(private readonly Session $session) {}

    public function key(Product $product): string
    {
        return "learn_exam_state_{$product->id}";
    }

    public function load(Product $product): ?ExamState
    {
        $state = $this->session->get($this->key($product));
        if (! is_array($state) || empty($state['question_ids'])) {
            return null;
        }

        return ExamState::fromSessionArray($state);
    }

    public function persist(Product $product, ExamState $state): void
    {
        $this->session->put($this->key($product), $state->toSessionArray());
    }

    public function clear(Product $product): void
    {
        $this->session->forget($this->key($product));
    }
}

