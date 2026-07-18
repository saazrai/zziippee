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
        $orders = Order::with(['items.product', 'user'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->subtotal,
                        ];
                    }),
                    'total_amount' => (float) $order->total_amount,
                    'status' => $order->status,
                    'created_at' => $order->created_at->toIso8601String(),
                ];
            });

        return response()->json(['orders' => $orders]);
    }
}
