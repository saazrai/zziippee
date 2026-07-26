<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DataAnonymizationService
{
    /** @var array<string, string> */
    protected array $anonymizationStrategies;

    /** @var array<string, string> */
    protected array $replacementValues;

    /** @var array<int, string> */
    protected array $excludeFields;

    public function __construct()
    {
        $this->anonymizationStrategies = config('privacy.anonymization.strategies', []);
        $this->replacementValues = config('privacy.anonymization.replacement_values', []);
        $this->excludeFields = config('privacy.anonymization.exclude_fields', []);
    }

    /** @param  array<int, string>  $preserveFields */
    public function anonymizeUser(User $user, array $preserveFields = []): void
    {
        Log::info('Starting anonymization', ['user_id' => $user->id]);

        $this->anonymizeUserFields($user, $preserveFields);
        $this->anonymizePrivacyConsents($user);

        Log::info('Completed anonymization', ['user_id' => $user->id]);
    }

    /** @param  array<int, string>  $preserveFields */
    protected function anonymizeUserFields(User $user, array $preserveFields): void
    {
        $updates = [];

        $systemFields = ['id', 'created_at', 'updated_at', 'deleted_at'];
        $preserveFields = array_merge($preserveFields, $systemFields);

        if (! in_array('name', $preserveFields)) {
            $updates['name'] = $this->replacementValues['name'] ?? 'Anonymous User';
        }

        if (! in_array('email', $preserveFields)) {
            $updates['email'] = $this->anonymizeEmail($user->email);
        }

        if (! in_array('email_verified_at', $preserveFields)) {
            $updates['email_verified_at'] = null;
        }

        if (! in_array('password', $preserveFields)) {
            $updates['password'] = Hash::make('anonymized_'.Str::random(16));
        }

        if (! in_array('remember_token', $preserveFields)) {
            $updates['remember_token'] = null;
        }

        $updates['google_id'] = null;
        $updates['avatar'] = null;

        $user->update($updates);
    }

    protected function anonymizePrivacyConsents(User $user): void
    {
        $user->privacyConsents()->update([
            'ip_address' => $this->anonymizeIpAddress($user->privacyConsents()->first()->ip_address ?? ''),
            'user_agent' => 'Anonymized User Agent',
        ]);
    }

    protected function anonymizeEmail(string $email): string
    {
        $hash = substr(hash('sha256', $email.config('app.key')), 0, 12);

        return "anonymized_{$hash}@deleted.user";
    }

    protected function maskPhone(string $phone): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (strlen($cleaned) < 6) {
            return 'XXX-XXXX';
        }

        $start = substr($cleaned, 0, 3);
        $end = substr($cleaned, -2);
        $middle = str_repeat('X', strlen($cleaned) - 5);

        return $start.'-'.$middle.'-'.$end;
    }

    protected function anonymizeIpAddress(string $ip): string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            $parts[3] = '0';

            return implode('.', $parts);
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = explode(':', $ip);
            for ($i = 4; $i < 8; $i++) {
                $parts[$i] = '0000';
            }

            return implode(':', $parts);
        }

        return '0.0.0.0';
    }

    /** @return array{can_anonymize: bool, blockers: array<int, string>} */
    public function canAnonymizeUser(User $user): array
    {
        $blockers = [];

        if ($this->hasActiveLegalHold($user)) {
            $blockers[] = 'User has active legal hold - cannot anonymize';
        }

        if ($this->hasRecentActivity($user, 30)) {
            $blockers[] = 'User has recent activity - consider waiting period';
        }

        return [
            'can_anonymize' => empty($blockers),
            'blockers' => $blockers,
        ];
    }

    protected function hasActiveLegalHold(User $user): bool
    {
        return false;
    }

    protected function hasRecentActivity(User $user, int $days): bool
    {
        return $user->updated_at->gt(now()->subDays($days));
    }

    protected function hasPendingTransactions(User $user): bool
    {
        return false;
    }

    /** @return array<string, mixed> */
    public function generateAnonymizationReport(User $user): array
    {
        return [
            'user_id' => $user->id,
            'original_email' => $user->email,
            'anonymization_date' => now(),
            'anonymized_fields' => [
                'user' => ['name', 'email', 'password', 'remember_token', 'google_id', 'avatar'],
                'privacy_consents' => ['ip_address', 'user_agent'],
                'diagnostics' => [],
            ],
            'preserved_fields' => ['id', 'created_at', 'updated_at'],
            'reason' => 'GDPR Right to Erasure Request',
            'performed_by' => auth()->id() ?? 'system',
        ];
    }
}
