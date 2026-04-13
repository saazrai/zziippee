<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

/**
 * DashboardController
 *
 * Handles the display of the admin dashboard with comprehensive statistics
 * and analytics about users, enrollments, courses, and vendors.
 */
class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * Retrieves statistics about users, enrollments, courses, and vendors,
     * along with distribution data for enrollment status, vendor course distribution,
     * and role distribution to power the admin dashboard.
     *
     * @return Response
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'new_users_today' => User::whereDate('created_at', Carbon::today())->count(),
            'new_users_week' => User::where('created_at', '>=', Carbon::now()->subWeek())->count(),

            'total_enrollments' => Enrollment::count(),
            'active_enrollments' => Enrollment::where('status', 'active')->count(),
            'enrollments_week' => Enrollment::where('purchased_at', '>=', Carbon::now()->subWeek())->count(),
            'total_courses' => Course::where('is_active', true)->count(),
            'total_vendors' => Vendor::where('is_active', true)->count(),
        ];

        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at', 'last_login_at']);

        $recentEnrollments = Enrollment::with([
            'user:id,name,email',
            'course:id,name,code',
        ])
            ->latest('purchased_at')
            ->take(5)
            ->get();

        $enrollmentStatusDistribution = Enrollment::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $vendorCourseDistribution = Vendor::withCount('courses')
            ->where('is_active', true)
            ->orderBy('courses_count', 'desc')
            ->take(5)
            ->get(['id', 'name', 'code']);

        $roleDistribution = User::selectRaw('COUNT(users.id) as count, roles.name as role')
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('model_has_roles.model_type', 'App\\Models\\User')
            ->orWhereNull('model_has_roles.model_id')
            ->groupBy('roles.name')
            ->get()
            ->map(function ($item) {
                return [
                    'role' => $item->role ?? 'No Role',
                    'count' => $item->count,
                ];
            });

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentEnrollments' => $recentEnrollments,
            'enrollmentStatusDistribution' => $enrollmentStatusDistribution,
            'vendorCourseDistribution' => $vendorCourseDistribution,
            'roleDistribution' => $roleDistribution,
        ]);
    }
}
