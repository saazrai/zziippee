<?php

namespace App\Contracts;

interface AIProviderInterface
{
    public function generate(string $prompt, array $options = []): string;

    public function streamToBuffer(string $prompt, array $options, callable $emit): string;

    public function getName(): string;

    public function getAvailableModels(): array;
}
