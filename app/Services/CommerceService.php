<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CommerceService
{
    public function __construct(
        private readonly OrderService $orders,
        private readonly PaymentVerificationService $payments,
    ) {}

    /** @return LengthAwarePaginator<int, Order> */
    public function ordersFor(User $user): LengthAwarePaginator
    {
        return $user->orders()
            ->with(['items', 'payment'])
            ->orderByDesc('created_at')
            ->paginate(20);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function checkout(User $user, array $data, string $gateway): array
    {
        $order = $this->orders->prepareAndCreateOrder($user, $data);

        return $this->orders->processCheckout($order, $gateway);
    }

    public function orderFor(User $user, string|int $orderId): Order
    {
        $order = Order::findOrFail($orderId);

        if ((int) $order->user_id !== (int) $user->id) {
            throw new AuthorizationException('Unauthorized access to this order.');
        }

        return $order->load(['items', 'payment', 'user']);
    }

    /** @return array{enabled: array<string>, default: string|null} */
    public function enabledGateways(): array
    {
        return $this->orders->getEnabledGateways();
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ModelNotFoundException
     * @throws AuthorizationException
     */
    public function verify(User $user, array $data): Payment
    {
        return $this->payments->verifyAndConfirm($user, $data);
    }
}
