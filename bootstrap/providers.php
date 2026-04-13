<?php

use App\Providers\AppServiceProvider;
use App\Providers\AuthServiceProvider;
use App\Providers\BrevoServiceProvider;
use App\Providers\BroadcastServiceProvider;

return [
    AppServiceProvider::class,
    AuthServiceProvider::class,
    BrevoServiceProvider::class,
    BroadcastServiceProvider::class,
];
