<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class GoogleAnalyticsService
{
    /**
     * Check if Google Analytics is enabled.
     *
     * ASVS V14.2.3: GA must not load before analytics consent is confirmed.
     * Consent itself lives in two places depending on who's asking:
     *   - Authenticated users: a real PrivacyConsent DB record (source of truth
     *     for CheckCookieConsent/EnforceConsentForAnalyticsAndMarketing), so we
     *     can check it here, server-side, for every page render.
     *   - Guests: consent only exists in the browser's localStorage
     *     (CookieConsentBanner.vue) — nothing server-side can see it (no cookie
     *     is ever set for it), so this method must NOT report enabled for a
     *     guest. Loading GA for a consenting guest is the existing client-side
     *     loadCookieScripts() call in CookieConsentBanner.vue's job, not this
     *     server-rendered tag.
     */
    public static function isEnabled(): bool
    {
        $user = Auth::user();
        $hasConsent = $user
            ? (bool) ($user->getConsentStatus()['categories']['analytics'] ?? false)
            : false;

        return ! config('app.debug') &&
               ! empty(config('services.google_analytics.measurement_id')) &&
               $hasConsent;
    }

    /**
     * Get the Google Analytics measurement ID.
     */
    public static function getMeasurementId(): ?string
    {
        return config('services.google_analytics.measurement_id');
    }

    /**
     * Get the Google Analytics stream configuration.
     *
     * @return array<string, mixed>
     */
    public static function getStreamConfig(): array
    {
        return [
            'stream_id' => config('services.google_analytics.stream_id'),
            'stream_url' => config('services.google_analytics.stream_url'),
            'stream_name' => config('services.google_analytics.stream_name'),
            'measurement_id' => static::getMeasurementId(),
        ];
    }

    /**
     * Generate JavaScript code for Google Analytics tracking.
     */
    public static function getTrackingScript(): string
    {
        if (! static::isEnabled()) {
            return '';
        }

        $measurementId = static::getMeasurementId();

        return "
        <!-- Google tag (gtag.js) -->
        <script async src=\"https://www.googletagmanager.com/gtag/js?id={$measurementId}\"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
          gtag('config', '{$measurementId}', {
            page_title: document.title,
            page_location: window.location.href,
            anonymize_ip: true,
            allow_google_signals: false,
            allow_ad_personalization_signals: false
          });
        </script>
        ";
    }

    /**
     * Get JavaScript code for custom event tracking.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function trackEvent(string $eventName, array $parameters = []): string
    {
        if (! static::isEnabled()) {
            return '';
        }

        $parametersJson = json_encode($parameters);

        return "
        <script>
          if (typeof gtag !== 'undefined') {
            gtag('event', '{$eventName}', {$parametersJson});
          }
        </script>
        ";
    }

    /**
     * Common events for zziippee tracking.
     */
    public static function trackQuestionAnswer(int $questionNumber, bool $isCorrect): string
    {
        return static::trackEvent('question_answer', [
            'question_number' => $questionNumber,
            'is_correct' => $isCorrect,
            'event_category' => 'engagement',
            'event_label' => 'quiz_interaction',
        ]);
    }

    public static function trackPhaseComplete(int $phase, float $score): string
    {
        return static::trackEvent('phase_complete', [
            'phase' => $phase,
            'score' => $score,
            'event_category' => 'assessment',
            'event_label' => 'phase_progression',
        ]);
    }
}
