<?php

namespace App\Http\Middleware;

use App\Models\Order;
use App\Models\OrderItem;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProductIsAccessible
{
    /**
     * Handle an incoming request.
     *
     * Validates:
     * - User has paid order access for course
     * - Access matches product_id + product_price_id (if provided)
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $courseId): Response
    {
        $user = $request->user();
        $courseId = $courseId; // From route parameter

        // Find paid order item for this user + course
        $accessQuery = OrderItem::query()
            ->whereHas('product', fn ($q) => $q->where('course_id', $courseId))
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', Order::STATUS_PAID);
            });

        // If product_id provided, enforce product-specific access
        if ($request->route('product_id')) {
            $accessQuery->where('product_id', $request->route('product_id'));
        }

        // If product_price_id provided, enforce price-plan-specific access
        if ($request->route('product_price_id')) {
            $accessQuery->where('product_price_id', $request->route('product_price_id'));
        }

        $access = $accessQuery->with('order')->first();

        if (! $access) {
            abort(403, 'You do not have access to this course.');
        }

        // Pass resolved access record to downstream middleware/controllers
        $request->merge(['purchase_access' => $access]);

        return $next($request);
    }
}
