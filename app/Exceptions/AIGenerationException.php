<?php

namespace App\Exceptions;

use RuntimeException;

class AIGenerationException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $prompt,
        public readonly ?string $rawOutput = null,
        public readonly ?string $detail = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }
}
