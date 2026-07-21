<?php

namespace Tests\Feature\Security;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);
    RateLimiter::clear('pbq-submit:'.$this->app->make('request')->ip());
});

// Rate limiter definitions are registered

test('pbq-submit rate limiter is registered', function () {
    expect(RateLimiter::limiter('pbq-submit'))->not->toBeNull();
});

test('crypto-tools rate limiter is registered', function () {
    expect(RateLimiter::limiter('crypto-tools'))->not->toBeNull();
});

test('ai-generation rate limiter is registered', function () {
    expect(RateLimiter::limiter('ai-generation'))->not->toBeNull();
});

test('question-import rate limiter is registered', function () {
    expect(RateLimiter::limiter('question-import'))->not->toBeNull();
});

// PBQ submit endpoint has throttle middleware

test('pbq submit route applies pbq-submit throttle middleware', function () {
    $route = collect(app('router')->getRoutes()->getRoutes())->first(
        fn ($r) => $r->getName() === 'api.pbqs.submit'
    );

    expect($route)->not->toBeNull();
    $middlewareList = implode(',', $route->gatherMiddleware());
    expect($middlewareList)->toContain('throttle:pbq-submit');
});
