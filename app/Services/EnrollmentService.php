<?php

namespace App\Services;

use App\Events\EnrollmentCreatedEvent;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function __construct(
        protected LoggingService $logging,
    ) {}

    /**
     * Enroll user from order items.
     * Uses product_price_id for access control.
     */
    public function enrollUserFromOrder(Order $order): void
    {
        $order->loadMissing('items.product');

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->enrollUserInCourse(
                    $order->user_id,
                    $item->product->course_id,
                    $order->id,
                    $item->product_id,
                    $item->product_price_id,
                    $order
                );
            }
        });

        $this->logging->payment('Enrollments created from order', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'items_count' => $order->items->count(),
        ]);
    }

    /**
     * Enroll user in free course.
     */
    public function enrollUserInFreeCourse(User $user, Course $course): Enrollment
    {
        if ($course->products()->whereHas('activePrices')->exists()) {
            throw new \InvalidArgumentException("Course {$course->id} is not free.");
        }

        return $this->enrollUserInCourse($user->id, $course->id, null, null, null);
    }

    /**
     * Revoke enrollments for order.
     * Revokes by product_id + product_price_id pair for correct access control.
     */
    public function revokeEnrollmentsForOrder(Order $order): void
    {
        $order->loadMissing('items.product');

        DB::transaction(function () use ($order) {
            // Revoke by product_id + product_price_id pair
            // This prevents revoking all products for a course when only one is refunded
            $courseProductPairs = $order->items->map(function (OrderItem $item) {
                return [
                    'course_id' => $item->product->course_id,
                    'product_id' => $item->product_id,
                    'product_price_id' => $item->product_price_id,
                ];
            })->filter(fn (array $p) => $p['course_id'] && $p['product_id']);

            foreach ($courseProductPairs as $pair) {
                Enrollment::where('user_id', $order->user_id)
                    ->where('course_id', $pair['course_id'])
                    ->where('product_id', $pair['product_id'])
                    ->where('product_price_id', $pair['product_price_id'])
                    ->where('status', 'active')
                    ->update([
                        'status' => 'revoked',
                        'revoked_at' => now(),
                    ]);
            }
        });

        $this->logging->payment('Enrollments revoked for order', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);
    }

    /**
     * Enroll user in course with product and price plan tracking.
     *
     * @param  int|null  $productPriceId  - Critical for access control
     */
    private function enrollUserInCourse(
        int $userId,
        int $courseId,
        ?int $orderId,
        ?int $productId,
        ?int $productPriceId,
        ?Order $order = null
    ): Enrollment {
        // Load order if not provided
        if (! $order && $orderId) {
            $order = Order::find($orderId);
        }

        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $userId, 'course_id' => $courseId],
            [
                'product_id' => $productId,
                'product_price_id' => $productPriceId, // Store price plan reference
                'status' => 'active',
                'purchased_at' => now(),
                'expires_at' => null, // Set below based on product duration
            ]
        );

        // Set expiry based on the purchased price plan's duration (null = lifetime)
        if ($productPriceId) {
            $price = ProductPrice::find($productPriceId);
            if ($price && $price->duration !== null) {
                $enrollment->update([
                    'expires_at' => now()->addMonths($price->duration),
                ]);
            }
        }

        // Update existing enrollment if it was revoked/expired/suspended
        if (
            ! $enrollment->wasRecentlyCreated
            && in_array($enrollment->status, ['revoked', 'expired', 'suspended'], true)
        ) {
            $enrollment->update([
                'status' => 'active',
                'product_id' => $productId,
                'product_price_id' => $productPriceId,
                'order_id' => $orderId,
                'purchased_at' => now(),
                'revoked_at' => null,
            ]);
            // Fire event on reinstatement
            if ($orderId && $order) {
                event(new EnrollmentCreatedEvent($enrollment, $order));
            }
        }

        // Fire event on new enrollment
        if ($enrollment->wasRecentlyCreated && $orderId && $order) {
            event(new EnrollmentCreatedEvent($enrollment, $order));
        }

        return $enrollment;
    }
}
