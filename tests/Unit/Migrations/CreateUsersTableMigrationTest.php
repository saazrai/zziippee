<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('users table migration rolls back cleanly on sqlite', function () {
    config(['database.default' => 'sqlite']);
    config(['database.connections.sqlite' => [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]]);
    DB::purge('sqlite');

    $migration = require database_path('migrations/0001_01_01_000000_create_users_table.php');

    $migration->up();
    $migration->down();

    expect(Schema::hasTable('users'))->toBeFalse();
});
