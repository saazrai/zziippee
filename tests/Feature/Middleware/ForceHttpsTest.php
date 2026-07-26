<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

/**
 * Asserts the response is not an HTTPS-upgrade redirect from ForceHttps.
 * Deliberately not assertOk(): the login route renders a full Inertia page,
 * which needs a Vite build this test environment doesn't have (a known,
 * unrelated environment limitation, not something ForceHttps controls) —
 * what actually proves ForceHttps let the request through is that it never
 * short-circuited into a 302-to-https before reaching the route.
 *
 * @param  TestResponse<Response>  $response
 */
function assertNotForcedToHttps(TestResponse $response): void
{
    if ($response->status() === 302) {
        expect($response->headers->get('Location'))->not->toStartWith('https://');
    } else {
        expect($response->status())->not->toBe(302);
    }
}

test('redirects an insecure request to https outside local/testing environments', function () {
    $this->app->detectEnvironment(fn () => 'production');

    $response = $this->get(route('login'));

    $response->assertRedirect();
    expect($response->headers->get('Location'))->toStartWith('https://');
});

test('does not redirect in the testing environment', function () {
    // ASVS V4.1.2 regression guard: this middleware once redirected every
    // web-route feature test in the suite because Pest's test client never
    // simulates HTTPS and 'testing' was not excluded alongside 'local'.
    $response = $this->get(route('login'));

    assertNotForcedToHttps($response);
});
