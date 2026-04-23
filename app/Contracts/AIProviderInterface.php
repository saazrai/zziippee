<?php

namespace App\Contracts;

interface AIProviderInterface
{
    public function generate(string $prompt, array $options = []): string;

    public function getName(): string;

    public function getAvailableModels(): array;
}
