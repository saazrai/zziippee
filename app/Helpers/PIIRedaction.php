<?php

namespace App\Helpers;

class PIIRedaction
{
    /**
     * Redact email address for logging purposes.
     * Preserves domain for debugging while anonymizing the local part.
     */
    public static function redactEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return 'redacted@domain.com';
        }

        [$local, $domain] = explode('@', $email, 2);
        $hash = substr(hash('sha256', $local), 0, 8);

        return "{$hash}@{$domain}";
    }

    /**
     * Redact IP address for logging purposes.
     * Truncates IPv4 last octet, IPv6 second half.
     */
    public static function redactIpAddress(string $ip): string
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
                return '0.0.0.0';
            }

            // IPv6 - truncate second half
            $parts = explode(':', $ip);
            for ($i = 4; $i < 8; $i++) {
                $parts[$i] = '***';
            }

            return implode(':', $parts);
        }

        // IPv4 - truncate last octet
        $parts = explode('.', $ip);
        $parts[3] = '***';

        return implode('.', $parts);
    }

    /**
     * Redact phone number for logging purposes.
     * Preserves first 3 and last 4 digits.
     */
    public static function redactPhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (strlen($cleaned) < 6) {
            return 'XXX-XXXX';
        }

        $start = substr($cleaned, 0, 3);
        $end = substr($cleaned, -4);
        $middle = str_repeat('*', strlen($cleaned) - 7);

        return "{$start}-{$middle}-{$end}";
    }

    /**
     * Redact sensitive payment data before logging.
     * Removes card details, CVV, and full address fields.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function redactPaymentData(array $data): array
    {
        $sensitiveKeys = [
            'card',
            'cvc',
            'cvc_check',
            'address_line1',
            'address_line2',
            'address_city',
            'address_state',
            'address_zip',
            'address_country',
            'token',
            'payment_method_details',
        ];

        foreach ($sensitiveKeys as $key) {
            if (isset($data[$key])) {
                $data[$key] = null;
            }
        }

        // Redact nested card object if present
        if (isset($data['card']) && is_array($data['card'])) {
            $cardKeys = ['last4', 'brand', 'exp_month', 'exp_year', 'fingerprint'];
            foreach ($cardKeys as $cardKey) {
                if (isset($data['card'][$cardKey])) {
                    $data['card'][$cardKey] = null;
                }
            }
        }

        return $data;
    }

    /**
     * Recursively redact sensitive fields from nested arrays.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $keysToRedact
     * @return array<string, mixed>
     */
    public static function redactNestedData(array $data, array $keysToRedact = []): array
    {
        foreach ($data as $key => $value) {
            if (in_array($key, $keysToRedact, true)) {
                $data[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $data[$key] = self::redactNestedData($value, $keysToRedact);
            }
        }

        return $data;
    }
}
