<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * PermissionController
 *
 * Handles permission and role management in the admin panel.
 * Allows creation, editing, and assignment of permissions to roles.
 */
class PermissionController extends Controller
{
    /**
     * Constructor.
     *
     * Requires manage permissions ability for all actions.
     */
    public function __construct()
    {
        $this->middleware('can:manage permissions');
    }

    /**
     * Display a listing of permissions.
     *
     * Retrieves paginated permissions with optional search filter.
     * Includes role assignment count and role list for each permission.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        $permissions = Permission::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy($sortBy, $sortOrder)
            ->paginate(15)
            ->withQueryString();

        // Get role assignments for each permission
        $permissions->getCollection()->transform(function ($permission) {
            $permission->setAttribute('roles_count', $permission->roles()->count());
            /** @phpstan-ignore property.notFound */
            $permission->roles_list = $permission->roles()->pluck('name')->toArray();

            return $permission;
        });

        return Inertia::render('admin/permissions/Index', [
            'permissions' => $permissions,
            'filters' => [
                'search' => $search,
                'sort_by' => $sortBy,
                'sort_order' => $sortOrder,
            ],
            'stats' => [
                'total_permissions' => Permission::count(),
                'total_roles' => Role::count(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new permission.
     *
     * @return Response
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return Inertia::render('admin/permissions/Create', [
            'roles' => $roles,
        ]);
    }

    /**
     * Store a newly created permission.
     *
     * Creates a new permission and optionally assigns it to specified roles.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'guard_name' => 'sometimes|string|max:255',
            'roles' => 'sometimes|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $permission = Permission::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name ?? 'web',
        ]);

        // Assign to roles if specified
        if ($request->roles) {
            $roles = Role::whereIn('id', $request->roles)->get();
            foreach ($roles as $role) {
                $role->givePermissionTo($permission);
            }
        }

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Display the specified permission.
     *
     * Shows permission details along with all roles it's assigned to.
     * Also provides list of roles not yet assigned for easy assignment.
     *
     * @return Response
     */
    public function show(Permission $permission)
    {
        $permission->load(['roles']);

        return Inertia::render('admin/permissions/Show', [
            'permission' => $permission,
            'roles' => $permission->roles,
            'available_roles' => Role::whereNotIn('id', $permission->roles->pluck('id'))->get(),
        ]);
    }

    /**
     * Show the form for editing the specified permission.
     *
     * @return Response
     */
    public function edit(Permission $permission)
    {
        $permission->load(['roles']);
        $allRoles = Role::orderBy('name')->get();

        return Inertia::render('admin/permissions/Edit', [
            'permission' => $permission,
            'roles' => $allRoles,
            'assigned_roles' => $permission->roles->pluck('id')->toArray(),
        ]);
    }

    /**
     * Update the specified permission.
     *
     * Updates permission name and optionally syncs role assignments.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions')->ignore($permission->id)],
            'guard_name' => 'sometimes|string|max:255',
            'roles' => 'sometimes|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $permission->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name ?? 'web',
        ]);

        // Sync roles
        if ($request->has('roles')) {
            // Remove all current role assignments
            $currentRoles = $permission->roles;
            foreach ($currentRoles as $role) {
                $role->revokePermissionTo($permission);
            }

            // Assign new roles
            if ($request->roles) {
                $roles = Role::whereIn('id', $request->roles)->get();
                foreach ($roles as $role) {
                    $role->givePermissionTo($permission);
                }
            }
        }

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified permission.
     *
     * Prevents deletion if the permission is assigned to any roles.
     *
     * @return RedirectResponse
     */
    public function destroy(Permission $permission)
    {
        // Check if permission is assigned to any roles
        if ($permission->roles()->count() > 0) {
            return back()->with('error', 'Cannot delete permission that is assigned to roles. Remove role assignments first.');
        }

        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }

    /**
     * Assign permission to a role.
     *
     * Quick action to assign a permission to a specific role.
     *
     * @return RedirectResponse
     */
    public function assignRole(Request $request, Permission $permission)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findOrFail($request->role_id);

        if (! $role->hasPermissionTo($permission)) {
            $role->givePermissionTo($permission);

            return back()->with('success', "Permission assigned to {$role->name} role.");
        }

        return back()->with('info', "Permission already assigned to {$role->name} role.");
    }

    /**
     * Remove permission from a role.
     *
     * Quick action to revoke a permission from a specific role.
     *
     * @return RedirectResponse
     */
    public function revokeRole(Request $request, Permission $permission)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findOrFail($request->role_id);

        if ($role->hasPermissionTo($permission)) {
            $role->revokePermissionTo($permission);

            return back()->with('success', "Permission revoked from {$role->name} role.");
        }

        return back()->with('info', "Permission not assigned to {$role->name} role.");
    }
}
