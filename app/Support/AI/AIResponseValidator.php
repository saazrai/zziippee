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
            } elseif ($type === 'quiz') {
                $this->assertQuizBlockContent($content, $index);
            }
        }

        $quizBlocks = array_filter($parsed['blocks'], fn ($b) => ($b['type'] ?? 'text') === 'quiz');
        $quizCount = count($quizBlocks);
        if ($quizCount !== 1) {
            throw new InvalidArgumentException("Study note must contain exactly 1 quiz block; found {$quizCount}.");
        }

        $lastBlock = end($parsed['blocks']);
        if (($lastBlock['type'] ?? 'text') !== 'quiz') {
            throw new InvalidArgumentException('The quiz block must be the last block in the study note.');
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
    private function assertQuizBlockContent(array $content, int $blockIndex): void
    {
        $questions = $content['questions'] ?? null;
        if (! is_array($questions) || count($questions) === 0) {
            throw new InvalidArgumentException("Block {$blockIndex} quiz content must have a non-empty questions array.");
        }

        $qCount = count($questions);
        if ($qCount < 3 || $qCount > 5) {
            throw new InvalidArgumentException("Block {$blockIndex} quiz must contain 3–5 questions; found {$qCount}.");
        }

        foreach ($questions as $qIdx => $question) {
            $label = "Block {$blockIndex}, question {$qIdx}";

            if (! is_string($question['content'] ?? null) || trim($question['content']) === '') {
                throw new InvalidArgumentException("{$label} must have a non-empty content string (question stem).");
            }

            $options = $question['options'] ?? null;
            if (! is_array($options) || count($options) !== 4) {
                throw new InvalidArgumentException("{$label} must have exactly 4 options.");
            }

            $correctOptions = $question['correct_options'] ?? null;
            if (! is_array($correctOptions) || count($correctOptions) < 1) {
                throw new InvalidArgumentException("{$label} must have a non-empty correct_options array.");
            }

            foreach ($correctOptions as $co) {
                if (! in_array($co, $options, true)) {
                    throw new InvalidArgumentException("{$label} each correct_options entry must exactly match one of the options.");
                }
            }

            $justifications = $question['justifications'] ?? null;
            if (! is_array($justifications) || count($justifications) !== 4) {
                throw new InvalidArgumentException("{$label} must have exactly 4 justifications (one per option).");
            }
        }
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
