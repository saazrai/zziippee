<?php

namespace App\Http\Middleware;

/**
 * Enrollment check for the mobile API v1.
 *
 * Delegates to EnsureUserEnrolled which already handles JSON responses
 * via $request->expectsJson() — no need to reimplement the access check.
 */
class EnsureEnrolledApi extends EnsureUserEnrolled
{
    // Inherits handle() from EnsureUserEnrolled unchanged.
}
