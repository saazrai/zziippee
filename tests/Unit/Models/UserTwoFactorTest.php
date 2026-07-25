<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('two factor columns are hidden and encrypted-cast', function () {
    $user = User::factory()->create([
        'two_factor_secret' => 'PLAINTEXTSECRET',
        'two_factor_recovery_codes' => ['code-one', 'code-two'],
    ]);

    $user->refresh();

    expect($user->two_factor_secret)->toBe('PLAINTEXTSECRET'); // decrypts transparently via cast
    expect($user->two_factor_recovery_codes)->toBe(['code-one', 'code-two']);
    expect($user->hasTwoFactorEnabled())->toBeFalse();

    $raw = DB::table('users')->where('id', $user->id)->value('two_factor_secret');
    expect($raw)->not->toBe('PLAINTEXTSECRET'); // stored encrypted, not plaintext

    expect(array_key_exists('two_factor_secret', $user->toArray()))->toBeFalse(); // still hidden
});
