<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    /**
     * Determine whether the user can view any enrollments.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view enrollments');
    }

    /**
     * Determine whether the user can view the enrollment.
     */
    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->can('view enrollments');
    }

    /**
     * Determine whether the user can create enrollments.
     */
    public function create(User $user): bool
    {
        return $user->can('create enrollments');
    }

    /**
     * Determine whether the user can update the enrollment.
     */
    public function update(User $user, Enrollment $enrollment): bool
    {
        return $user->can('update enrollments');
    }

    /**
     * Determine whether the user can revoke the enrollment.
     */
    public function revoke(User $user, Enrollment $enrollment): bool
    {
        return $user->can('revoke enrollments');
    }

    /**
     * Determine whether the user can delete the enrollment.
     */
    public function delete(User $user, Enrollment $enrollment): bool
    {
        return $user->can('delete enrollments');
    }

    /**
     * Determine whether the user can reactivate a revoked enrollment.
     */
    public function reactivate(User $user, Enrollment $enrollment): bool
    {
        return $user->can('reactivate enrollments');
    }

    /**
     * Determine whether the user can mark enrollment as expired.
     */
    public function expire(User $user, Enrollment $enrollment): bool
    {
        return $user->can('expire enrollments');
    }
}
