<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
         \App\Models\Enrollment::class => \App\Policies\EnrollmentPolicy::class,
         \App\Models\Course::class => \App\Policies\CoursePolicy::class,
         \App\Models\Payment::class => \App\Policies\PaymentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Configure password validation rules to match frontend requirements:
        // - At least 12 characters long
        // - Must include at least 3 of: uppercase, lowercase, numbers, special characters
        Password::defaults(function () {
            return Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });
    }
}
