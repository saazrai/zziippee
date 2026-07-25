<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Policies\CoursePolicy;
use App\Policies\EnrollmentPolicy;
use App\Policies\PaymentPolicy;
use App\Rules\NotContextSpecificWord;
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
        Enrollment::class => EnrollmentPolicy::class,
        Course::class => CoursePolicy::class,
        Payment::class => PaymentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // ASVS 5.0 V6.2.5: passwords of any composition must be permitted —
        // no rules limiting character types. Only length + breach-checking enforced.
        Password::defaults(function () {
            return Password::min(12)
                ->uncompromised()
                ->rules([new NotContextSpecificWord]);
        });
    }
}
