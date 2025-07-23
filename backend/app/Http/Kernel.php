<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        // ... existing middleware ...
        'superadmin' => \App\Http\Middleware\SuperadminMiddleware::class,
        'active' => \App\Http\Middleware\CheckActiveUser::class,
        // ... existing middleware ...
    ];
} 