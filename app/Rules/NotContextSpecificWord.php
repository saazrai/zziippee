<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotContextSpecificWord implements ValidationRule
{
    /**
     * Words that must not appear (case-insensitively) inside a password, per
     * the documented list in docs/AUTHENTICATION_SECURITY.md (ASVS 5.0 V6.1.2 / V6.2.11).
     *
     * @var list<string>
     */
    private const BANNED_WORDS = [
        'zziippee',
        'saazacademy',
        'securestart',
        'comptia',
        'isc2',
        'isaca',
        'eccouncil',
        'password',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalized = strtolower((string) $value);

        foreach (self::BANNED_WORDS as $word) {
            if (str_contains($normalized, $word)) {
                $fail('The :attribute must not contain easily guessable words related to this application.');

                return;
            }
        }
    }
}
