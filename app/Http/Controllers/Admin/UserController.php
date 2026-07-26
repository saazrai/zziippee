<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

/**
 * UserController
 *
 * Handles CRUD operations for user management in the admin panel.
 * Includes role assignment, status toggling, and bulk operations.
 */
class UserController extends Controller
{
    /**
     * Display a listing of users.
     *
     * Retrieves paginated users with optional filtering by search term,
     * role, and status (active/inactive).
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $this->authorize('view users');

        $query = User::query();

        // Apply search filter on name and email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        // Filter by status (active/inactive)
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->latest('id')->paginate(15);

        return Inertia::render('admin/users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
            'roles' => Role::all(['id', 'name']),
        ]);
    }

    /**
     * Show the form for creating a new user.
     *
     * @return Response
     */
    public function create()
    {
        $this->authorize('create users');

        return Inertia::render('admin/users/Create', [
            'roles' => Role::all(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created user in storage.
     *
     * Creates a new user with the provided details and assigns a role.
     * Password is automatically hashed before storage.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $this->authorize('create users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
            'is_active' => ['boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     *
     * Shows user details along with their enrollments and recent audit activity.
     *
     * @return Response
     */
    public function show(User $user)
    {
        $this->authorize('view users');

        $user->load(['roles', 'audits' => function ($query) {
            $query->latest()->take(10);
        }]);

        return Inertia::render('admin/users/Show', [
            'user' => $user,
            'enrollments' => $user->courseEnrollments()
                ->with('course.vendor')
                ->latest('enrolled_at')
                ->take(5)
                ->get(['id', 'course_id', 'status', 'enrolled_at']),
        ]);
    }

    /**
     * Show the form for editing the specified user.
     *
     * @return Response
     */
    public function edit(User $user)
    {
        $this->authorize('edit users');

        return Inertia::render('admin/users/Edit', [
            'user' => $user->load('roles'),
            'roles' => Role::all(['id', 'name']),
            'can' => [
                'assign_roles' => auth()->user()->can('assign roles'),
            ],
        ]);
    }

    /**
     * Update the specified user in storage.
     *
     * Updates user details including optional password change and role assignment.
     * Password is only updated if provided. Role assignment requires appropriate permissions.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('edit users');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'is_active' => ['boolean'],
        ];

        // Only validate password if provided
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Rules\Password::defaults()];
        }

        // Only allow role assignment if user has permission
        if (auth()->user()->can('assign roles') && $request->has('role')) {
            $rules['role'] = ['required', 'exists:roles,name'];
        }

        $validated = $request->validate($rules);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'] ?? true,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        // Update role if permission allows and role was provided
        if (auth()->user()->can('assign roles') && isset($validated['role'])) {
            $user->syncRoles([$validated['role']]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     *
     * Deletes a user after validating they are not the current user
     * and not the last super admin.
     *
     * @return RedirectResponse
     */
    public function destroy(User $user)
    {
        $this->authorize('delete users');

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last super admin
        if ($user->hasRole('super-admin')) {
            $superAdminCount = User::role('super-admin')->count();
            if ($superAdminCount <= 1) {
                return back()->with('error', 'Cannot delete the last super admin.');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle user active status.
     *
     * Quick action to activate or deactivate a user account.
     * Prevents deactivating the current user's account.
     *
     * ASVS V7.4.2: When deactivating, proactively purge all sessions
     * and tokens immediately rather than waiting for next request.
     *
     * @return JsonResponse
     */
    public function toggleStatus(User $user)
    {
        $this->authorize('edit users');

        // Prevent deactivating yourself
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'You cannot deactivate your own account.'], 403);
        }

        $user->update(['is_active' => ! $user->is_active]);

        // V7.4.2: Proactively purge sessions when deactivating
        if (! $user->is_active) {
            $this->purgeUserSessions($user);
        }

        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
            'message' => $user->is_active ? 'User activated.' : 'User deactivated.',
        ]);
    }

    /**
     * Terminate all sessions for a specific user.
     *
     * ASVS V7.4.5: Admins can terminate sessions for an individual user.
     *
     * @return JsonResponse
     */
    public function terminateSessions(User $user)
    {
        $this->authorize('edit users');

        $this->purgeUserSessions($user);

        return response()->json([
            'success' => true,
            'message' => 'All sessions terminated for '.$user->name.'.',
        ]);
    }

    /**
     * Purge all web sessions and API tokens for a user.
     *
     * Used by both toggleStatus (deactivation) and terminateSessions.
     */
    private function purgeUserSessions(User $user): void
    {
        // Delete web sessions from the database session store
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->delete();

        // Revoke all Sanctum API tokens (mobile devices)
        $user->tokens()->delete();
    }

    /**
     * Bulk delete users.
     *
     * Deletes multiple users at once, excluding the current user
     * and any super admins.
     *
     * @return RedirectResponse
     */
    public function bulkDelete(Request $request)
    {
        $this->authorize('delete users');

        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:users,id'],
        ]);

        // Remove current user's ID and super admins
        $usersToDelete = User::whereIn('id', $validated['ids'])
            ->where('id', '!=', auth()->id())
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'super-admin');
            })
            ->pluck('id');

        User::whereIn('id', $usersToDelete)->delete();

        return back()->with('success', count($usersToDelete).' users deleted successfully.');
    }
}
