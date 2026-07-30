<?php

namespace Tests\Feature;

use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyConsentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User without consent should be redirected to consent page
     */
    public function test_user_without_consent_redirected_to_consent_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect('/privacy/consent');
    }

    /**
     * User without consent should see consent page
     */
    public function test_user_without_consent_sees_consent_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/privacy/consent');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('policyVersion')
        );
    }

    /**
     * Consent page should show the support contact email, not the transactional "from" address
     */
    public function test_consent_page_shows_support_contact_email(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/privacy/consent');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->where('contactEmail', config('mail.support.address'))
        );
    }

    /**
     * User can accept privacy policy and access app
     */
    public function test_user_can_accept_privacy_policy(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => true,
        ]);

        $response->assertRedirect();

        // Verify consent was stored
        $this->assertDatabaseHas('privacy_consents', [
            'user_id' => $user->id,
            'regulation' => 'GDPR',
            'is_consent_given' => true,
            'consent_version' => '1.0',
        ]);
    }

    /**
     * User with consent should access dashboard directly
     */
    public function test_user_with_consent_accesses_dashboard_directly(): void
    {
        $user = User::factory()->create();

        // Give user privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'essential' => true,
                'analytics' => false,
                'marketing' => false,
            ],
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Library'));
    }

    /**
     * User should be redirected to intended page after consenting
     */
    public function test_user_redirected_to_intended_page_after_consent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect('/privacy/consent');

        // Session should have intended URL stored
        $this->assertEquals('http://localhost:8000/dashboard', session('url.intended'));

        // Now accept consent
        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => true,
        ]);

        $response->assertRedirect();
    }

    /**
     * User can access consent page without being blocked
     */
    public function test_user_can_access_consent_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/privacy/consent');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('policyVersion')
        );
    }

    /**
     * User without consent cannot access settings page (blocked by middleware)
     */
    public function test_user_without_consent_redirected_from_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/privacy/settings');

        $response->assertRedirect('/privacy/consent');
    }

    /**
     * Consent page should not be accessible without auth
     */
    public function test_guest_cannot_access_consent_page(): void
    {
        $response = $this->get('/privacy/consent');

        $response->assertRedirect('/login');
    }

    /**
     * User with consent can access settings page
     */
    public function test_user_with_consent_can_access_settings(): void
    {
        $user = User::factory()->create();

        // Give user privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/privacy/settings');

        $response->assertStatus(200);
    }

    /**
     * Consent submission without checkbox should fail
     */
    public function test_consent_submission_without_checkbox_fails(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => false,
        ]);

        $response->assertSessionHasErrors('consent_given');
    }

    /**
     * Consent record should include IP address
     */
    public function test_consent_record_includes_ip_address(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => true,
        ]);

        $response->assertRedirect();

        $consent = PrivacyConsent::where('user_id', $user->id)
            ->where('is_consent_given', true)
            ->first();

        $this->assertNotNull($consent);
        $this->assertNotNull($consent->ip_address);
    }

    /**
     * Consent record should include user agent
     */
    public function test_consent_record_includes_user_agent(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => true,
        ]);

        $response->assertRedirect();

        $consent = PrivacyConsent::where('user_id', $user->id)
            ->where('is_consent_given', true)
            ->first();

        $this->assertNotNull($consent);
        $this->assertNotNull($consent->user_agent);
    }

    /**
     * Consent record should include consent preferences
     */
    public function test_consent_record_includes_preferences(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/privacy/consent', [
            'consent_given' => true,
        ]);

        $response->assertRedirect();

        $consent = PrivacyConsent::where('user_id', $user->id)
            ->where('is_consent_given', true)
            ->first();

        $this->assertNotNull($consent);
        $this->assertNotNull($consent->consent_preferences);
        $this->assertTrue($consent->consent_preferences['cookie_consent_given']);
    }

    /**
     * User can update cookie preferences after consenting
     */
    public function test_user_can_update_cookie_preferences(): void
    {
        $user = User::factory()->create();

        // First give privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
        ]);

        // Update cookie preferences
        $response = $this->actingAs($user)->post('/legal/privacy/cookie-consent', [
            'essential' => true,
            'analytics' => true,
            'marketing' => false,
            'functional' => false,
        ]);

        $response->assertRedirect();

        // Verify preferences were saved
        $consent = PrivacyConsent::where('user_id', $user->id)
            ->where('is_consent_given', false)
            ->first();

        $this->assertNotNull($consent);
        $this->assertTrue($consent->consent_preferences['cookie_consent_given']);
        $this->assertTrue($consent->consent_preferences['essential']);
        $this->assertTrue($consent->consent_preferences['analytics']);
        $this->assertFalse($consent->consent_preferences['marketing']);
    }

    /**
     * User can update privacy settings after consenting
     */
    public function test_user_can_update_privacy_settings(): void
    {
        $user = User::factory()->create();

        // First give privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
        ]);

        // Update privacy settings
        $response = $this->actingAs($user)->post('/privacy/settings', [
            'marketing_consent' => true,
            'analytics_consent' => true,
            'third_party_consent' => false,
        ]);

        $response->assertRedirect();

        // Verify settings were saved
        $this->assertDatabaseHas('privacy_settings', [
            'user_id' => $user->id,
            'marketing_consent' => true,
            'analytics_consent' => true,
            'third_party_consent' => false,
        ]);
    }

    /**
     * Consent history should be displayed on settings page
     */
    public function test_consent_history_displayed_on_settings_page(): void
    {
        $user = User::factory()->create();

        // Create consent record
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now()->subYear(),
            'consented_at' => now()->subYear(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'essential' => true,
                'analytics' => false,
                'marketing' => false,
            ],
        ]);

        $response = $this->actingAs($user)->get('/privacy/settings');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('consents')
        );
    }

    /**
     * Multiple consent records should be tracked
     */
    public function test_multiple_consent_records_tracked(): void
    {
        $user = User::factory()->create();

        // Create multiple consent records
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now()->subYear(),
            'consented_at' => now()->subYear(),
        ]);

        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '2.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/privacy/settings');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->has('consents')
        );
    }

    /**
     * User consent status should be correct
     */
    public function test_user_consent_status_is_correct(): void
    {
        $user = User::factory()->create();

        // User should need consent initially
        $this->assertTrue($user->needsConsent());
        $this->assertFalse($user->hasGivenPrivacyConsent());

        // Give user privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
        ]);

        // User should have given privacy consent
        $this->assertTrue($user->hasGivenPrivacyConsent());
    }

    /**
     * Consent should be required before registration (config check)
     */
    public function test_consent_required_for_registration(): void
    {
        $this->assertTrue(config('privacy.consent.required_for_registration'));
    }

    /**
     * Consent should be required for OAuth (config check)
     */
    public function test_consent_required_for_oauth(): void
    {
        $this->assertTrue(config('privacy.consent.required_for_oauth'));
    }
}
