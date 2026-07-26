<?php

namespace Tests\Feature\Security;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');

    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage pbqs']);

    $role = Role::create(['name' => 'admin']);
    $role->givePermissionTo(['access admin panel', 'manage pbqs']);

    $this->admin = User::factory()->create(['is_active' => true]);
    $this->admin->assignRole('admin');
    // AdminAccess middleware requires MFA for admin-panel access (ASVS 6.3.3).
    $this->admin->forceFill(['two_factor_confirmed_at' => now(), 'two_factor_secret' => 'test-secret'])->save();
});

// H-01 — SVG uploads must be rejected

test('SVG file upload is rejected with 422', function () {
    $svg = UploadedFile::fake()->createWithContent(
        'malicious.svg',
        '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
    );

    $response = $this->actingAs($this->admin)
        ->postJson(route('api.admin.pbqs.upload-background'), [
            'image' => $svg,
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['image']);
});

test('PNG file upload is accepted', function () {
    $png = UploadedFile::fake()->image('background.png', 800, 600);

    $response = $this->actingAs($this->admin)
        ->postJson(route('api.admin.pbqs.upload-background'), [
            'image' => $png,
        ]);

    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'url', 'path']);
});

test('JPEG file upload is accepted', function () {
    $jpeg = UploadedFile::fake()->image('background.jpg', 800, 600);

    $response = $this->actingAs($this->admin)
        ->postJson(route('api.admin.pbqs.upload-background'), [
            'image' => $jpeg,
        ]);

    $response->assertStatus(200);
});

test('file larger than 5MB is rejected', function () {
    $large = UploadedFile::fake()->image('huge.png')->size(6000); // 6MB

    $response = $this->actingAs($this->admin)
        ->postJson(route('api.admin.pbqs.upload-background'), [
            'image' => $large,
        ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['image']);
});

test('non-image file disguised as PNG is rejected', function () {
    $fake = UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["cmd"]); ?>');
    // Rename to .png extension — the `image` rule will check MIME type via getimagesize()
    $disguised = new UploadedFile($fake->path(), 'shell.png', 'image/png', null, true);

    $response = $this->actingAs($this->admin)
        ->postJson(route('api.admin.pbqs.upload-background'), [
            'image' => $disguised,
        ]);

    $response->assertStatus(422);
});

test('unauthenticated upload attempt is rejected', function () {
    $png = UploadedFile::fake()->image('background.png');

    $response = $this->postJson(route('api.admin.pbqs.upload-background'), [
        'image' => $png,
    ]);

    $response->assertStatus(401);
});
