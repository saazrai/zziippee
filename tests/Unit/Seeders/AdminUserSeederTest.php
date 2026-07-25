<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('seeded admin password is not the literal default and is not guessable', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'saaz.rai@gmail.com')->firstOrFail();

    expect(Hash::check('Password', $admin->password))->toBeFalse();
});

test('seeding the admin user twice does not reset an already-changed password', function () {
    $this->seed(RolesAndPermissionsSeeder::class);
    $this->seed(AdminUserSeeder::class);

    $admin = User::where('email', 'saaz.rai@gmail.com')->firstOrFail();
    $admin->update(['password' => Hash::make('a-real-password-the-admin-chose')]);

    $this->seed(AdminUserSeeder::class);

    $admin->refresh();
    expect(Hash::check('a-real-password-the-admin-chose', $admin->password))->toBeTrue();
});
