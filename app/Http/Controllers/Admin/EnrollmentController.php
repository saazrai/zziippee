<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Admin\InertiaController;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\FilterBuilderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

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
       *
       * @return Response
       */
    public function index(Request $request)
      {
          // Get filter parameters
          $search = $request->get('search');
          $status = $request->get('status');
          $courseId = $request->get('course_id');
          $userId = $request->get('user_id');
          $dateFrom = $request->get('date_from');
          $dateTo = $request->get('date_to');
          $perPage = $request->get('per_page', 15);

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

          return $this->inertia('Admin/Enrollments/Index', [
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
       *
       * @return Response
       */
    public function show(Enrollment $enrollment)
      {
          $this->authorize('view', $enrollment);

          $enrollment->load([
              'user:id,name,email,created_at',
              'course:id,name,code',
              'product:id,name,prices',
              'order:id,order_number,status,total_amount',
              'productPrice:id,plan,duration,price',
          ]);

          // Get enrollment history/audit log
          $history = DB::table('model_has_roles')
              ->join('users', 'model_has_roles.model_id', '=', 'users.id')
              ->where('model_has_roles.model_id', $enrollment->user_id)
              ->select('users.name as user_name', 'users.email', 'model_has_roles.created_at', 'roles.name as role')
              ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
              ->orderBy('model_has_roles.created_at', 'desc')
              ->limit(20)
              ->get();

          return $this->inertia('Admin/Enrollments/Show', [
              'enrollment' => $enrollment,
              'history' => $history,
          ]);
      }

      /**
       * Update enrollment status.
       *
       * Changes the status of an enrollment and sets appropriate timestamps
       * for completed, revoked, or expired statuses.
       *
       * @return RedirectResponse
       */
    public function updateStatus(UpdateEnrollmentRequest $request, Enrollment $enrollment)
      {
          $this->authorize('update', $enrollment);

          $validated = $request->validated();

          $enrollment->update([
              'status' => $validated['status'],
          ]);

          // Set appropriate timestamp based on status
          if ($validated['status'] === 'completed') {
              $enrollment->update(['completed_at' => now()]);
          } elseif ($validated['status'] === 'revoked') {
              $enrollment->update(['revoked_at' => now()]);
          }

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

          $enrollment->update([
              'status' => 'revoked',
              'revoked_at' => now(),
          ]);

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

          $enrollment->update([
              'status' => 'active',
              'revoked_at' => null,
          ]);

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

          $enrollment->update([
              'status' => 'expired',
              'expires_at' => now(),
          ]);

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
          // This would implement CSV/Excel export functionality
          // For now, return a simple response
          return response()->json(['message' => 'Export functionality to be implemented']);
      }

      /**
       * Get enrollment statistics.
       *
       * Returns counts for total, active, completed, revoked, expired enrollments
       * plus count of enrollments expiring within the next 7 days.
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
