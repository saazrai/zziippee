<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Events\PaymentConfirmedEvent;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

/**
 * AdminOrderController
 *
 * Handles order management in the admin panel.
 * Provides order listing, filtering, status management, and sales analytics.
 */
class AdminOrderController extends InertiaController
{
    /**
     * Display a listing of orders.
     *
     * Retrieves paginated orders with comprehensive filtering:
     * - Search by user name/email or order number
     * - Filter by status (pending, processing, paid, failed, cancelled, refunded)
     * - Filter by date range
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Order::class);

        // Get filter parameters
        $search = $request->get('search');
        $status = $request->get('status');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $perPage = $request->get('per_page', 15);

        // Build the query with eager loading
        $query = Order::with(['user:id,name,email', 'items' => function ($q) {
            $q->with('product:id,name');
        }])->orderBy('created_at', 'desc');

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhere('order_number', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Apply date range filter
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Get paginated results
        $orders = $query->paginate($perPage)->withQueryString();

        // Calculate statistics
        $stats = $this->getOrderStatistics($dateFrom, $dateTo);

        // Get recent activity
        $recentActivity = $this->getRecentActivity();

        return $this->inertia('admin/orders/Index', [
            'orders' => $orders,
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'per_page' => $perPage,
            ],
            'statusOptions' => OrderStatus::options(),
        ]);
    }

    /**
     * Display a specific order.
     *
     * Shows order details including user, items, payment information.
     */
    public function show(Order $order): Response
    {
        $this->authorize('view', $order);

        $order->load([
            'user:id,name,email,created_at',
            'items' => function ($q) {
                $q->with('product:id,name');
            },
            'payment',
        ]);

        return $this->inertia('admin/orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Update order status.
     *
     * Changes the status of an order (pending, processing, paid, failed, cancelled, refunded).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('updateStatus', $order);

        $request->validate([
            'status' => 'required|in:'.implode(',', OrderStatus::values()),
        ]);

        $newStatus = $request->status;
        $oldStatus = $order->status->value;

        if ($newStatus === $oldStatus) {
            return $this->successRedirect('Order status updated successfully');
        }

        // ASVS V2.3.2: Enforce valid state transitions
        $validTransitions = [
            'pending' => ['processing', 'paid', 'cancelled', 'failed'],
            'processing' => ['paid', 'cancelled', 'failed'],
            'paid' => ['refunded'],
            'failed' => ['pending', 'cancelled'],
            'cancelled' => ['pending'],
            'refunded' => [],
        ];

        if (! in_array($newStatus, $validTransitions[$oldStatus] ?? [])) {
            return back()->with('error', "Invalid transition from {$oldStatus} to {$newStatus}.");
        }

        $order->update([
            'status' => $newStatus,
            'paid_at' => $newStatus === 'paid' && ! $order->paid_at ? now() : $order->paid_at,
        ]);

        if ($newStatus === 'paid') {
            event(new PaymentConfirmedEvent($order));
        }

        return $this->successRedirect('Order status updated successfully');
    }

    /**
     * Export orders.
     *
     * TODO: Implement CSV/Excel export functionality.
     * Currently returns a placeholder response.
     *
     * @return JsonResponse
     */
    public function export(Request $request)
    {
        // This would implement CSV/Excel export functionality
        // For now, return a simple response
        return response()->json(['message' => 'Export functionality to be implemented']);
    }

    /**
     * Get order statistics.
     *
     * Calculates comprehensive order metrics including total orders,
     * completed/pending/cancelled counts, revenue, average order value,
     * revenue growth, monthly revenue trends, and top products.
     *
     * @param  string|null  $dateFrom  Start date for filtering
     * @param  string|null  $dateTo  End date for filtering
     * @return array{total_orders: int, completed_orders: int, pending_orders: int, cancelled_orders: int, total_revenue: string, average_order_value: string, revenue_growth: float, monthly_revenue: Collection<int, array{period: string, revenue: float, orders: int}>, top_products: Collection<int, \stdClass>, conversion_rate: float}
     */
    private function getOrderStatistics($dateFrom = null, $dateTo = null): array
    {
        $query = Order::query();

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Basic counts
        $totalOrders = $query->count();
        $completedOrders = (clone $query)->where('status', 'paid')->count();
        $pendingOrders = (clone $query)->where('status', 'pending')->count();
        $cancelledOrders = (clone $query)->where('status', 'cancelled')->count();

        // Revenue calculations
        $totalRevenue = (clone $query)->where('status', 'paid')->sum('total_amount');
        $averageOrderValue = $completedOrders > 0 ? $totalRevenue / $completedOrders : 0;

        // Period comparisons (last 30 days vs previous 30 days)
        $currentPeriodStart = Carbon::now()->subDays(30);
        $previousPeriodStart = Carbon::now()->subDays(60);
        $previousPeriodEnd = Carbon::now()->subDays(30);

        $currentPeriodRevenue = Order::where('status', 'paid')
            ->where('created_at', '>=', $currentPeriodStart)
            ->sum('total_amount');

        $previousPeriodRevenue = Order::where('status', 'paid')
            ->whereBetween('created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->sum('total_amount');

        $revenueGrowth = $previousPeriodRevenue > 0
            ? (($currentPeriodRevenue - $previousPeriodRevenue) / $previousPeriodRevenue) * 100
            : 0;

        // Monthly revenue for chart (last 12 months)
        /** @var Collection<int, object> $rawMonthly */
        $rawMonthly = Order::where('status', 'paid')
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->selectRaw('EXTRACT(YEAR FROM created_at) as year, EXTRACT(MONTH FROM created_at) as month, SUM(total_amount) as revenue, COUNT(*) as orders')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $monthlyRevenue = $rawMonthly->map(function (object $item): array {
            return [
                'period' => Carbon::createFromDate((int) $item->year, (int) $item->month, 1)->format('M Y'),
                'revenue' => (float) $item->revenue,
                'orders' => (int) $item->orders,
            ];
        });

        // Top products
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'paid')
            ->selectRaw('products.name, COUNT(order_items.id) as total_sold, SUM(order_items.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        return [
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => number_format($totalRevenue, 2),
            'average_order_value' => number_format($averageOrderValue, 2),
            'revenue_growth' => round($revenueGrowth, 1),
            'monthly_revenue' => $monthlyRevenue,
            'top_products' => $topProducts,
            'conversion_rate' => $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100, 1) : 0,
        ];
    }

    /**
     * Get recent order activity.
     *
     * Returns the 10 most recent orders with user and status information.
     *
     * @return array<int, array{id: int, user_name: string|null, amount: float, status: string, created_at: string}>
     */
    private function getRecentActivity(): array
    {
        return Order::with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function (Order $order): array {
                return [
                    'id' => $order->id,
                    'user_name' => $order->user->name ?? 'Guest',
                    'amount' => (float) $order->total_amount,
                    'status' => $order->status,
                    'created_at' => $order->created_at->diffForHumans(),
                ];
            })
            ->toArray();
    }
}
