<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of roles
     */
    public function index(): View
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('dashboard.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role
     */
    public function create(): View
    {
        $permissions = Permission::active()->get()->groupBy('group');
        return view('dashboard.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        DB::transaction(function () use ($request) {
            $role = Role::create([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'is_active' => true,
            ]);

            if ($request->has('permissions')) {
                $role->permissions()->sync($request->permissions);
            }
        });

        return redirect()->route('dashboard.roles.index')
            ->with('success', 'Role berhasil dibuat.');
    }

    /**
     * Display the specified role
     */
    public function show(Role $role): View
    {
        $role->load('permissions', 'users');
        return view('dashboard.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified role
     */
    public function edit(Role $role): View
    {
        $permissions = Permission::active()->get()->groupBy('group');
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('dashboard.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($request, $role) {
            $role->update([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active'),
            ]);

            $role->permissions()->sync($request->permissions ?? []);
        });

        return redirect()->route('dashboard.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified role
     */
    public function destroy(Role $role): RedirectResponse
    {
        // Check if role has users
        if ($role->users()->count() > 0) {
            return redirect()->route('dashboard.roles.index')
                ->with('error', 'Tidak dapat menghapus role yang masih memiliki user.');
        }

        $role->delete();

        return redirect()->route('dashboard.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    /**
     * Toggle role active status
     */
    public function toggleStatus(Role $role): RedirectResponse
    {
        $role->update(['is_active' => !$role->is_active]);
        
        $status = $role->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('dashboard.roles.index')
            ->with('success', "Role berhasil {$status}.");
    }
}