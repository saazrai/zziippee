<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates PBQ `text_input` answers when components declare `input_validation`.
 */
final class PbqTextInputValidator
{
    /**
     * @param  array<string, mixed>  $answers  component_id => string|string[]|mixed
     * @param  list<array<string, mixed>>  $components
     * @return list<string> Human-readable errors (empty if valid)
     */
    public static function validationErrors(array $answers, array $components): array
    {
        $errors = [];

        foreach ($components as $component) {
            if (($component['type'] ?? '') !== 'text_input') {
                continue;
            }

            $rule = $component['input_validation'] ?? null;
            if (! is_string($rule) || $rule === '') {
                continue;
            }

            $componentId = $component['id'] ?? '';
            if ($componentId === '') {
                continue;
            }

            $raw = $answers[$componentId] ?? [];
            if (is_string($raw)) {
                $raw = $raw !== '' ? [$raw] : [];
            }
            if (! is_array($raw)) {
                $raw = [];
            }

            $value = isset($raw[0]) && is_string($raw[0]) ? trim($raw[0]) : '';
            if ($value === '') {
                continue;
            }

            if (! self::isValid($value, $rule)) {
                $label = $component['label'] ?? $component['description'] ?? $componentId;
                $errors[] = self::message($label, $rule);
            }
        }

        return $errors;
    }

    public static function isValid(string $value, string $rule): bool
    {
        return match ($rule) {
            'ipv4' => filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false,
            'ipv6' => filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false,
            'ipv4_or_ipv6' => filter_var($value, FILTER_VALIDATE_IP) !== false,
            default => true,
        };
    }

    private static function message(string $label, string $rule): string
    {
        $hint = match ($rule) {
            'ipv4' => 'Invalid IPv4.',
            'ipv6' => 'Invalid IPv6.',
            'ipv4_or_ipv6' => 'Invalid IP address.',
            default => 'Invalid value.',
        };

        if ($label === '') {
            return $hint;
        }

        return "{$label}: {$hint}";
    }
}
