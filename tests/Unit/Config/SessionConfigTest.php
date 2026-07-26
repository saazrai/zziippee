<?php

// ASVS V7.2.x regression guard: the __Host- cookie prefix requires the
// Secure attribute and is only honored by browsers on responses served over
// HTTPS. Local dev (`php artisan serve`) and this test environment both run
// over plain HTTP, so applying the prefix (or forcing secure=true) here
// would make browsers silently reject the session cookie — breaking login
// with no visible error, since Pest's test client doesn't enforce real
// browser cookie policy and would never catch it.

test('session cookie name has no __Host- prefix in the testing environment', function () {
    expect(config('session.cookie'))->not->toStartWith('__Host-');
});

test('session cookie is not marked secure in the testing environment', function () {
    expect(config('session.secure'))->toBeFalsy();
});
