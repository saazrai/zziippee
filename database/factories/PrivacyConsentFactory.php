<?php

namespace Database\Factories;

use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrivacyConsent>
 */
class PrivacyConsentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
      *
     * @var string
      */
    protected $model = PrivacyConsent::class;

    /**
     * Define the model's default state.
      *
     * @return array<string, mixed>
      */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => false,
            'consent_given_at' => null,
            'consent_type' => null,
            'consented_at' => null,
            'withdrawn_at' => null,
            'withdrawal_ip' => null,
            'consent_preferences' => [
                 'cookie_consent_given' => false,
                 'strictly_necessary' => true,
                 'functional' => false,
                 'analytics' => false,
                 'marketing' => false,
             ],
             'ip_address' => null,
             'user_agent' => null,
             'consent_region' => null,
         ];
     }

     /**
      * Indicate that consent was given.
      */
    public function given(): static
    {
        return $this->state(fn (array $attributes) => [
             'is_consent_given' => true,
             'consent_given_at' => now(),
             'consented_at' => now(),
             'consent_preferences' => [
                 'cookie_consent_given' => true,
                 'strictly_necessary' => true,
                 'functional' => true,
                 'analytics' => true,
                 'marketing' => true,
             ],
         ]);
     }

     /**
      * Indicate that consent is expired (older than 1 year).
      */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
             'is_consent_given' => true,
             'consent_given_at' => now()->subYear(),
             'consented_at' => now()->subYear(),
             'consent_preferences' => [
                 'cookie_consent_given' => true,
                 'strictly_necessary' => true,
                 'functional' => false,
                 'analytics' => false,
                 'marketing' => false,
             ],
         ]);
     }

     /**
      * Indicate that cookie consent was not given.
      */
    public function withoutCookieConsent(): static
     {
        return $this->state(fn (array $attributes) => [
             'consent_preferences' => [
                 'cookie_consent_given' => false,
                 'strictly_necessary' => true,
                 'functional' => false,
                 'analytics' => false,
                 'marketing' => false,
             ],
         ]);
     }
}
