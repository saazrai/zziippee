<?php

namespace App\Support\AI;

use InvalidArgumentException;

class AIResponseValidator
{
    public function parse(string $rawOutput): array
    {
        $candidates = [
            trim($rawOutput),
            $this->extractJsonObject(trim($rawOutput)),
            $this->stripMarkdownFence(trim($rawOutput)),
        ];

        foreach ($candidates as $candidate) {
            if (! is_string($candidate) || $candidate === '') {
                continue;
            }

            $decoded = json_decode($candidate, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        throw new InvalidArgumentException('AI output is not valid JSON.');
    }

    public function validate(array $parsed): void
    {
        if (! isset($parsed['study_note']) || ! is_array($parsed['study_note'])) {
            throw new InvalidArgumentException('Missing required key: study_note.');
        }

        if (! isset($parsed['blocks']) || ! is_array($parsed['blocks']) || count($parsed['blocks']) === 0) {
            throw new InvalidArgumentException('Missing required key: non-empty blocks array.');
        }

        $blockCount = count($parsed['blocks']);
        if ($blockCount < 5 || $blockCount > 15) {
            throw new InvalidArgumentException("Block count {$blockCount} is outside the required range of 5–15.");
        }

        foreach ($parsed['blocks'] as $index => $block) {
            $content = $block['content'] ?? null;
            if (! is_array($content)) {
                throw new InvalidArgumentException("Block {$index} missing content object.");
            }

            $type = $block['type'] ?? 'text';
            if ($type === 'text') {
                $this->assertTextBlockMarkdown($content, $index);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $parsed
     */
    public function validateRegeneratedTextBlock(array $parsed): void
    {
        $content = $parsed['content'] ?? null;
        if (! is_array($content)) {
            throw new InvalidArgumentException('Regenerated block missing content object.');
        }

        $this->assertTextBlockMarkdown($content, 0);
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function assertTextBlockMarkdown(array $content, int $blockIndex): void
    {
        $markdown = $content['markdown'] ?? null;
        if (! is_string($markdown) || trim($markdown) === '') {
            throw new InvalidArgumentException("Block {$blockIndex} must include a non-empty content.markdown string.");
        }

        if (strlen(trim($markdown)) < 40) {
            throw new InvalidArgumentException("Block {$blockIndex} content.markdown is too short; provide substantive study material.");
        }
    }

    private function extractJsonObject(string $raw): string
    {
        $start = strpos($raw, '{');
        $end = strrpos($raw, '}');
        if ($start === false || $end === false || $end <= $start) {
            return '';
        }

        return substr($raw, $start, ($end - $start) + 1);
    }

    private function stripMarkdownFence(string $raw): string
    {
        return trim(preg_replace('/^```(?:json)?|```$/m', '', $raw) ?? '');
    }
}
