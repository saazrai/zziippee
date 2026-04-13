<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /**
     * Determine whether the user can view any payments.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view payments');
    }

    /**
     * Determine whether the user can view the payment.
     */
    public function view(User $user, Payment $payment): bool
    {
        return $user->can('view payments');
    }

    /**
     * Determine whether the user can create payments.
     */
    public function create(User $user): bool
    {
        return $user->can('create payments');
    }

    /**
     * Determine whether the user can capture an authorized payment.
     */
    public function capture(User $user, Payment $payment): bool
    {
        return $user->can('capture payments');
    }

    /**
     * Determine whether the user can refund the payment.
     */
    public function refund(User $user, Payment $payment): bool
    {
        return $user->can('refund payments');
    }

    /**
     * Determine whether the user can authorize a payment.
     */
    public function authorize(User $user, Payment $payment): bool
    {
        return $user->can('authorize payments');
    }
}
