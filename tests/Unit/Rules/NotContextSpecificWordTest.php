<?php

use App\Rules\NotContextSpecificWord;
use Illuminate\Support\Facades\Validator;

test('rejects passwords containing a banned context-specific word', function (string $password) {
    $validator = Validator::make(['password' => $password], [
        'password' => [new NotContextSpecificWord],
    ]);

    expect($validator->fails())->toBeTrue();
})->with([
    'zziippee2026',
    'SaazAcademy123456',
    'securestart-pass',
    'MyCompTIApassword',
]);

test('accepts passwords with no banned words', function () {
    $validator = Validator::make(['password' => 'correcthorsebatterystaple'], [
        'password' => [new NotContextSpecificWord],
    ]);

    expect($validator->passes())->toBeTrue();
});
