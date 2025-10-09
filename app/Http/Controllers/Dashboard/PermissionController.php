<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermissionController extends Controller
{
    
    public function index(): View
    {
        $permissions = Permission::active()->get()->groupBy('group');
        return view('dashboard.permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        $groups = Permission::getGroups();
        return view('dashboard.permissions.create', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'group' => 'nullable|string|max:255',
        ]);

        Permission::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'group' => $request->group,
            'is_active' => true,
        ]);

        return redirect()->route('dashboard.permissions.index')
            ->with('success', 'Permission berhasil dibuat.');
    }

    public function show(Permission $permission): View
    {
        $permission->load('roles');
        return view('dashboard.permissions.show', compact('permission'));
    }

    public function edit(Permission $permission): View
    {
        $groups = Permission::getGroups();
        return view('dashboard.permissions.edit', compact('permission', 'groups'));
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $permission->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'group' => $request->group,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('dashboard.permissions.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {

        if ($permission->roles()->count() > 0) {
            return redirect()->route('dashboard.permissions.index')
                ->with('error', 'Tidak dapat menghapus permission yang masih digunakan oleh role.');
        }

        $permission->delete();

        return redirect()->route('dashboard.permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }

    public function toggleStatus(Permission $permission): RedirectResponse
    {
        $permission->update(['is_active' => !$permission->is_active]);
        
        $status = $permission->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('dashboard.permissions.index')
            ->with('success', "Permission berhasil {$status}.");
    }
}