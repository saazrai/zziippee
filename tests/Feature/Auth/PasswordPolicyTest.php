<?php

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

test('password policy enforces 12 character minimum', function () {
    $validator = Validator::make(['password' => 'Short1!'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('password'))->toContain('at least 12 characters');
});

test('password policy does not require mixed case', function () {
    $validator = Validator::make(['password' => 'alllowercasepassphrase'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy does not require numbers', function () {
    $validator = Validator::make(['password' => 'nonumbershereatall'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy does not require symbols', function () {
    $validator = Validator::make(['password' => 'nosymbolshereatall12'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->passes())->toBeTrue();
});

test('password policy accepts any composition of at least 12 characters', function () {
    $passwords = [
        'simplyuniquephrasehere',
        'MyS3cur3P@ssw0rd!',
        'bluekittysparkles42',
        'YELLOWFLOWERSANDTREES',
    ];

    foreach ($passwords as $password) {
        $validator = Validator::make(['password' => $password], [
            'password' => ['required', Password::defaults()],
        ]);

        expect($validator->passes())->toBeTrue("Password '{$password}' should be valid");
    }
});

test('password policy still rejects breached passwords', function () {
    $validator = Validator::make(['password' => 'password12345'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
});

test('password policy rejects the documented context-specific word list', function () {
    $validator = Validator::make(['password' => 'zziippee-super-secret'], [
        'password' => ['required', Password::defaults()],
    ]);

    expect($validator->fails())->toBeTrue();
});
