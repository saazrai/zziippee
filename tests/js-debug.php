<?php

// Debug script to check auth/middleware behavior
require_once __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Http\Middleware\AdminAccess;
use App\Models\User;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Container\Container;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Route;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Fresh DB setup
Permission::create(['name' => 'access admin panel']);
$role = Role::create(['name' => 'admin']);
$role->givePermissionTo('access admin panel');

$user = User::factory()->create(['email' => 'test@test.com', 'is_active' => true]);
$user->assignRole('admin');

// Test auth
echo 'Auth check: '.(auth()->check() ? 'yes' : 'no')."\n";
echo 'User has perm: '.($user->hasPermissionTo('access admin panel') ? 'yes' : 'no')."\n";

// Now test with request simulation
$request = Request::create('/admin/master/question-types', 'GET');
$route = Route::get('/admin/master/question-types', function () {
    return 'ok';
});

$container = new Container;
$pipeline = new Pipeline($container);
$middlewareStack = [
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestsDuringMaintenance::class,
    SubstituteBindings::class,
];

// Add auth middleware
$middlewareStack[] = Authenticate::class;
// Add AdminAccess middleware
$middlewareStack[] = AdminAccess::class;

echo "Middleware stack:\n";
foreach ($middlewareStack as $m) {
    echo "  - $m\n";
}
