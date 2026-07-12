<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the order.
     */
    public function view(User $user): bool
    {
        return $user->can('manage orders');
    }

    /**
     * Determine whether the user can update the order status.
     */
    public function updateStatus(User $user): bool
    {
        return $user->can('manage orders');
    }
}
