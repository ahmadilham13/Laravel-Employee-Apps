<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Create a new PermissionController instance.
     */
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    /**
     * Display a listing of the permissions.
     */
    public function index(): View
    {
        $permissions = $this->permissionService->getAllPermissionsWithRelations();

        return view('admin.permissions.index', compact('permissions'));
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        $this->permissionService->createPermission($validated);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Remove the specified permission from storage.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        $error = $this->permissionService->deletePermission($permission);

        if ($error) {
            return redirect()->route('admin.permissions.index')
                ->with('error', $error);
        }

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
