<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class AdminStatsController extends Controller
{
    public function index(): JsonResponse
    {
        $totalCourses = Course::count();
        $paidCourses = Course::whereNotNull('price')->where('price', '>', 0)->count();
        $freeCourses = Course::whereNull('price')->orWhere('price', 0)->count();
        $totalOrders = Order::where('status', 'paid')->count();
        $totalRevenue = Order::where('status', 'paid')->sum('total_amount');

        return response()->json([
            'stats' => [
                'totalCourses' => $totalCourses,
                'paidCourses' => $paidCourses,
                'freeCourses' => $freeCourses,
                'totalOrders' => $totalOrders,
                'totalRevenue' => (float) $totalRevenue,
            ],
        ]);
    }

    public function products(): JsonResponse
    {
        $products = Course::orderBy('created_at', 'desc')->paginate(20);

        return response()->json(['products' => $products]);
    }

    public function recentOrders(): JsonResponse
    {
        /** @var Order[] $orders */
        $orders = Order::with(['items.product', 'user'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $ordersData = [];

        foreach ($orders as $order) {
            $items = [];

            foreach ($order->items as $item) {
                $items[] = [
                    'id' => (int) $item->id,
                    'product_id' => $item->product_id,
                    'quantity' => (int) $item->quantity,
                    'subtotal' => (float) $item->subtotal,
                ];
            }

            $ordersData[] = [
                'id' => (int) $order->id,
                'order_number' => $order->order_number,
                'items' => $items,
                'total_amount' => (float) $order->total_amount,
                'status' => $order->status,
                'created_at' => $order->created_at->toIso8601String(),
            ];
        }

        return response()->json(['orders' => $ordersData]);
    }
}
