<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the user's dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Get enrolled courses count
        $enrolledCoursesCount = $user->enrollments()->where('status', 'active')->count();

        // Get recent activity (enrollments)
        $recentEnrollments = $user->enrollments()
            ->with('course:id,name,code')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return inertia('dashboard/Index', [
            'enrolledCoursesCount' => $enrolledCoursesCount,
            'recentEnrollments' => $recentEnrollments,
        ]);
    }
}
