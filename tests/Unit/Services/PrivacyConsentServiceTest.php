<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\PrivacyConsent;
use App\Models\User;
use App\Services\PrivacyConsentService;
use Carbon\Carbon;
use Tests\TestCase;

final class PrivacyConsentServiceTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    private PrivacyConsentService $service;

    protected function setUp(): void
     {
        parent::setUp();
        $this->service = new PrivacyConsentService();
        Carbon::setTestNow(Carbon::parse('2026-04-13 12:00:00'));
     }

    public function test_get_consent_status_returns_defaults_when_no_consent(): void
     {
        $user = User::factory()->create();

        $status = $this->service->getConsentStatus($user);

        $this->assertFalse($status['consent_given']);
        $this->assertNull($status['consent_date']);
        $this->assertTrue($status['categories']['strictly_necessary']);
        $this->assertFalse($status['categories']['functional']);
        $this->assertFalse($status['categories']['analytics']);
        $this->assertFalse($status['categories']['marketing']);
     }

    public function test_get_consent_status_returns_consent_with_preferences(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-01-01 10:00:00'),
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'cookie_consent_date' => '2026-01-01 10:00:00',
                'strictly_necessary' => true,
                'functional' => true,
                'analytics' => false,
                'marketing' => true,
            ],
        ]);

        $status = $this->service->getConsentStatus($user);

        $this->assertTrue($status['consent_given']);
        $this->assertEquals('2026-01-01 10:00:00', $status['consent_date']->format('Y-m-d H:i:s'));
        $this->assertTrue($status['categories']['strictly_necessary']);
        $this->assertTrue($status['categories']['functional']);
        $this->assertFalse($status['categories']['analytics']);
        $this->assertTrue($status['categories']['marketing']);
     }

    public function test_get_consent_status_falls_back_to_consent_given_at_when_no_cookie_consent_date(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-02-01 14:30:00'),
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'strictly_necessary' => true,
            ],
        ]);

        $status = $this->service->getConsentStatus($user);

        $this->assertTrue($status['consent_given']);
        $this->assertEquals('2026-02-01 14:30:00', $status['consent_date']->format('Y-m-d H:i:s'));
     }

    public function test_has_given_privacy_consent_returns_true_when_consent_exists(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-01-01'),
        ]);

        $this->assertTrue($this->service->hasGivenPrivacyConsent($user));
     }

    public function test_has_given_privacy_consent_returns_false_when_no_consent(): void
     {
        $user = User::factory()->create();

        $this->assertFalse($this->service->hasGivenPrivacyConsent($user));
     }

    public function test_has_given_privacy_consent_returns_false_when_consent_not_given(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => false,
            'consent_given_at' => Carbon::parse('2026-01-01'),
        ]);

        $this->assertFalse($this->service->hasGivenPrivacyConsent($user));
     }

    public function test_has_given_privacy_consent_returns_true_for_latest_consent(): void
     {
        $user = User::factory()->create();

        // Older consent with false
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => false,
            'consent_given_at' => Carbon::parse('2025-01-01'),
        ]);

        // Newer consent with true
        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '2.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-01-01'),
        ]);

        $this->assertTrue($this->service->hasGivenPrivacyConsent($user));
     }

    public function test_needs_consent_returns_true_when_no_consent(): void
     {
        $user = User::factory()->create();

        $this->assertTrue($this->service->needsConsent($user));
     }

    public function test_needs_consent_returns_true_when_consent_not_given(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-01-01'),
            'consent_preferences' => [
                'cookie_consent_given' => false,
            ],
        ]);

        $this->assertTrue($this->service->needsConsent($user));
     }

    public function test_needs_consent_returns_true_when_consent_expired(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2025-01-01 12:00:00'), // More than 1 year ago
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
        ]);

        $this->assertTrue($this->service->needsConsent($user));
     }

    public function test_needs_consent_returns_false_when_consent_valid(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-03-01 12:00:00'), // Within 1 year
            'consent_preferences' => [
                'cookie_consent_given' => true,
            ],
        ]);

        $this->assertFalse($this->service->needsConsent($user));
     }

    public function test_needs_consent_handles_null_preferences(): void
     {
        $user = User::factory()->create();

        PrivacyConsent::create([
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => Carbon::parse('2026-03-01 12:00:00'),
            'consent_preferences' => null,
        ]);

        $this->assertTrue($this->service->needsConsent($user));
     }
}
