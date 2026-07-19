<?php

namespace App\Services;

use Mews\Purifier\Facades\Purifier;

class HtmlSanitizationService
{
    /**
     * Sanitize HTML content to prevent XSS attacks while preserving safe formatting.
     */
    public function sanitize(string $html, string $config = 'study_notes'): string
    {
        if ($html === '') {
            return '';
        }

        return Purifier::clean($html, $config);
    }

    /**
     * Recursively sanitize all HTML strings in a block content structure.
     *
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    public function sanitizeBlockContent(array $content, string $config = 'study_notes'): array
    {
        return $this->sanitizeArray($content, $config);
    }

    /**
     * @param  array<int|string, mixed>  $array
     * @return array<int|string, mixed>
     */
    private function sanitizeArray(array $array, string $config): array
    {
        foreach ($array as $key => $value) {
            if (is_string($value) && ($key === 'html' || $key === 'body' || $key === 'text' || $key === 'explanation' || str_contains($value, '<'))) {
                $array[$key] = $this->sanitize($value, $config);
            } elseif (is_array($value)) {
                $array[$key] = $this->sanitizeArray($value, $config);
            }
        }

        return $array;
    }
}
