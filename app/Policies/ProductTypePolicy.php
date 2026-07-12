<?php

namespace App\Policies;

use App\Models\User;

class ProductTypePolicy
{
    /**
     * Determine whether the user can create product types.
     */
    public function create(User $user): bool
    {
        return $user->can('manage system settings');
    }

    /**
     * Determine whether the user can view product types.
     */
    public function view(User $user): bool
    {
        return $user->can('view settings');
    }

    /**
     * Determine whether the user can update product types.
     */
    public function update(User $user): bool
    {
        return $user->can('manage system settings');
    }

    /**
     * Determine whether the user can delete product types.
     */
    public function delete(User $user): bool
    {
        return $user->can('manage system settings');
    }

    /**
     * Determine whether the user can toggle product type status.
     */
    public function toggleStatus(User $user): bool
    {
        return $user->can('manage system settings');
    }
}
