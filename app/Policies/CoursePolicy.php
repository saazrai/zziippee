<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * Determine whether the user can view any courses.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view courses');
    }

    /**
     * Determine whether the user can view the course.
     */
    public function view(User $user, Course $course): bool
    {
        return $user->can('view courses');
    }

    /**
     * Determine whether the user can create courses.
     */
    public function create(User $user): bool
    {
        return $user->can('create courses');
    }

    /**
     * Determine whether the user can update the course.
     */
    public function update(User $user, Course $course): bool
    {
        return $user->can('update courses');
    }

    /**
     * Determine whether the user can delete the course.
     *
     * The has-enrollments check lives in CourseController::destroy(), which
     * redirects with a friendly flash message — not here, which would
     * surface as a raw 403 authorization page instead of that message.
     */
    public function delete(User $user, Course $course): bool
    {
        return $user->can('delete courses');
    }

    /**
     * Determine whether the user can toggle course status.
     */
    public function toggleStatus(User $user, Course $course): bool
    {
        return $user->can('update courses');
    }
}
