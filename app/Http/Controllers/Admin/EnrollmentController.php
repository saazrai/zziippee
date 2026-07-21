<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\FilterBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

/**
 * EnrollmentController
 *
 * Handles enrollment management in the admin panel.
 * Provides filtering, status management, and statistics for course enrollments.
 */
class EnrollmentController extends InertiaController
{
    /**
     * Inject dependencies.
     */
    public function __construct(
        private FilterBuilderService $filterBuilder
    ) {}

    /**
     * Display a listing of enrollments.
     *
     * Retrieves paginated enrollments with comprehensive filtering:
     * - Search by user name/email, course name/code, or product name
     * - Filter by status, course, user, and date range
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Enrollment::class);

        // Get filter parameters
        $search = (string) $request->get('search', '');
        $status = $request->get('status');
        $courseId = $request->get('course_id');
        $userId = $request->get('user_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $perPage = $request->get('per_page', 15);

        if ($status === 'all') {
            $status = null;
        }
        if ($courseId === 'all') {
            $courseId = null;
        }

        // Build the query with eager loading
        $query = Enrollment::with(['user:id,name,email', 'course:id,name,code', 'product:id,name', 'order:id,order_number'])
            ->orderBy('created_at', 'desc');

        // Apply filters using FilterBuilderService
        $query = $this->filterBuilder->applySearch($query, $search, [], [
            'user' => ['name', 'email'],
            'course' => ['name', 'code'],
            'product' => ['name'],
        ]);
        $query = $this->filterBuilder->applyStatusFilter($query, $status);
        $query = $this->filterBuilder->applyFilter($query, $courseId, 'course_id');
        $query = $this->filterBuilder->applyFilter($query, $userId, 'user_id');
        $query = $this->filterBuilder->applyDateRangeFilter($query, $dateFrom, $dateTo, 'created_at');

        // Get paginated results
        $enrollments = $query->paginate($perPage)->withQueryString();

        // Get statistics
        $stats = $this->getEnrollmentStatistics();

        // Get courses for filter dropdown
        $courses = Course::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return $this->inertia('admin/enrollments/Index', [
            'enrollments' => $enrollments,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'course_id' => $courseId,
                'user_id' => $userId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
            'courses' => $courses,
            'statusOptions' => EnrollmentStatus::options(),
        ]);
    }

    /**
     * Display a specific enrollment.
     *
     * Shows enrollment details including associated user, course, product,
     * order information, and enrollment history.
     */
    public function show(Enrollment $enrollment): Response
    {
        $this->authorize('view', $enrollment);

        $enrollment->load([
            'user:id,name,email,created_at',
            'course:id,name,code',
            'product:id,name',
            'order:id,order_number,status,total_amount',
            'productPrice:id,plan,duration,price',
        ]);

        // Get enrollment history/audit log
        $history = DB::table('model_has_roles')
            ->join('users', 'model_has_roles.model_id', '=', 'users.id')
            ->where('model_has_roles.model_id', $enrollment->user_id)
            ->select('users.name as user_name', 'users.email', 'users.created_at', 'roles.name as role')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->orderBy('users.created_at', 'desc')
            ->limit(20)
            ->get();

        return $this->inertia('admin/enrollments/Show', [
            'enrollment' => $enrollment,
            'history' => $history,
        ]);
    }

    /**
     * Update enrollment status.
     *
     * Changes the status of an enrollment using action verb methods.
     *
     * @return RedirectResponse
     */
    public function updateStatus(UpdateEnrollmentRequest $request, Enrollment $enrollment)
    {
        $this->authorize('update', $enrollment);

        $validated = $request->validated();
        $status = $validated['status'];

        // Use action verb methods based on status
        match ($status) {
            'completed' => $enrollment->markAsCompleted(),
            'revoked' => $enrollment->revoke(),
            'active' => $enrollment->updateStatus('active'),
            'expired' => $enrollment->markAsExpired(),
            'suspended' => $enrollment->updateStatus('suspended'),
            default => throw new \InvalidArgumentException("Invalid enrollment status: {$status}"),
        };

        return $this->successRedirect('Enrollment status updated successfully');
    }

    /**
     * Revoke an enrollment.
     *
     * Quick action to revoke a user's enrollment, setting revoked_at timestamp.
     *
     * @return RedirectResponse
     */
    public function revoke(Enrollment $enrollment)
    {
        $this->authorize('revoke', $enrollment);

        $enrollment->revoke();

        return $this->successRedirect('Enrollment revoked successfully');
    }

    /**
     * Reactivate a revoked enrollment.
     *
     * Restores an enrollment by setting status back to active
     * and clearing the revoked_at timestamp.
     *
     * @return RedirectResponse
     */
    public function reactivate(Enrollment $enrollment)
    {
        $this->authorize('reactivate', $enrollment);

        $enrollment->reactivate();

        return $this->successRedirect('Enrollment reactivated successfully');
    }

    /**
     * Mark enrollment as expired.
     *
     * Sets the enrollment status to expired and records the expiration timestamp.
     *
     * @return RedirectResponse
     */
    public function expire(Enrollment $enrollment)
    {
        $this->authorize('expire', $enrollment);

        $enrollment->markAsExpired();

        return $this->successRedirect('Enrollment marked as expired');
    }

    /**
     * Export enrollments.
     *
     * TODO: Implement CSV/Excel export functionality.
     * Currently returns a placeholder response.
     *
     * @return JsonResponse
     */
    public function export(Request $request)
    {
        $this->authorize('viewAny', Enrollment::class);

        // This would implement CSV/Excel export functionality
        // For now, return a simple response
        return response()->json(['message' => 'Export functionality to be implemented']);
    }

    /**
     * Get enrollment statistics.
     *
     * Returns counts for total, active, completed, revoked, expired enrollments
     * plus count of enrollments expiring within the next 7 days.
     *
     * @return array<string, int>
     */
    private function getEnrollmentStatistics(): array
    {
        $total = Enrollment::count();
        $active = Enrollment::where('status', 'active')->count();
        $completed = Enrollment::where('status', 'completed')->count();
        $revoked = Enrollment::where('status', 'revoked')->count();
        $expired = Enrollment::where('status', 'expired')->count();

        // Expiring soon (next 7 days)
        $expiringSoon = Enrollment::where('status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(7))
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'completed' => $completed,
            'revoked' => $revoked,
            'expired' => $expired,
            'expiring_soon' => $expiringSoon,
        ];
    }
}
