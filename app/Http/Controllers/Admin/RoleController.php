<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index(): View
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->get();

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $permissions = Permission::all();

        // Group permissions by prefix/resource
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('admin.roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        // Don't allow editing Super Admin's permissions directly if needed,
        // but let's allow it, or restrict it for stability.
        $permissions = Permission::all();
        $groupedPermissions = $this->groupPermissions($permissions);
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,'.$role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        // Prevent renaming the super-admin role to protect routing and authorization consistency
        if ($role->name === 'super-admin' && $validated['name'] !== 'super-admin') {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot rename the Super Admin role.');
        }

        $role->update([
            'name' => $validated['name'],
        ]);

        // Sync permissions (for super-admin, we might enforce full permissions, but let's allow custom syncing)
        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'super-admin') {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot delete the Super Admin role.');
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Cannot delete role that is currently assigned to users.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Helper to group permissions by their suffix/prefix for easier visual categorization.
     *
     * @param  Collection  $permissions
     * @return array<string, Collection>
     */
    private function groupPermissions($permissions): array
    {
        $groups = [];

        foreach ($permissions as $permission) {
            $name = $permission->name;
            $parts = explode('-', $name);

            // Determine key category based on suffixes/prefixes
            if (count($parts) > 1) {
                $category = end($parts); // 'users', 'roles', 'permissions', 'attendance'
            } else {
                $category = 'general';
            }

            $groups[$category][] = $permission;
        }

        // Convert grouped arrays to collections
        return array_map(fn ($group) => collect($group), $groups);
    }
}
