<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;

class AdminStatsController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $paidCourses = Course::whereNotNull('price')->where('price', '>', 0)->count();
        $freeCourses = Course::whereNull('price')->orWhere('price', 0)->count();
        $totalOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');

        return response()->json([
            'totalCourses' => $totalCourses,
            'paidCourses' => $paidCourses,
            'freeCourses' => $freeCourses,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    public function products()
    {
        $products = Course::orderBy('created_at', 'desc')->paginate(20);

        return response()->json(['products' => $products]);
    }

    public function recentOrders()
    {
        $orders = Order::with('items')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return response()->json(['orders' => $orders]);
    }
}
