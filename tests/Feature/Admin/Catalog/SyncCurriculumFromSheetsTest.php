<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\User;
use App\Services\GoogleSheetsService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    $adminRole = Role::create(['name' => 'admin']);
    $adminRole->givePermissionTo('access admin panel');

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->course = Course::factory()->create(['code' => 'SY0-701']);
});

test('syncFromSheets returns 422 when spreadsheet is not found', function () {
    $this->mock(GoogleSheetsService::class, function ($mock) {
        $mock->shouldReceive('findSpreadsheetByName')
            ->once()
            ->with('SY0-701')
            ->andThrow(new \RuntimeException("Google Sheets document 'SY0-701' not found in Drive."));
    });

    $response = $this->actingAs($this->adminUser)
        ->postJson(route('admin.catalog.courses.sync-from-sheets', $this->course));

    $response->assertStatus(422);
    $response->assertJsonFragment(['message' => "Google Sheets document 'SY0-701' not found in Drive."]);
});
