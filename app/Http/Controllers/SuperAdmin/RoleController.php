<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('guard_name', 'web')->whereNotIn('name',['super_admin'])
            ->with('permissions')
            ->get();

        $permissions = Permission::where('guard_name', 'web')->get();

        return view('SuperAdmin.CreateRole', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:roles,name', 'permissions' => 'required|array']);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions($request->permissions);

        return redirect()->back()->with('success', 'Role Created Successfully');
    }

    public function show(Role $role)
    {
        $role->load('permissions');

        return view('SuperAdmin.ShowRole',compact('role'));
    }

    public function edit(Role $role)
{
    $permissions = Permission::where('guard_name', 'web')->get();
    $rolePermissions = $role->permissions->pluck('name')->toArray();

    return view('SuperAdmin.EditRole', compact('role', 'permissions', 'rolePermissions'));
}

public function update(Request $request, Role $role)
{
    $request->validate([
        'name' => 'required|unique:roles,name,' . $role->id,
        'permissions' => 'required|array'
    ]);

    $role->update(['name' => $request->name]);

    $role->syncPermissions($request->permissions);

    return redirect()->route('super_admin.roles.index')->with('success', 'Role updated successfully');
}

public function destroy(Role $role)
{
    if ($role->name === 'super_admin') {
        return redirect()->back()->with('error', 'Cannot delete the Super Admin role!');
    }

    if ($role->users()->count() > 0) {
        return redirect()->back()->with('error', 'This role is currently assigned to admins. Reassign them before deleting.');
    }

    $role->delete();

    return redirect()->route('super_admin.roles.index')->with('success', 'Role deleted successfully');
}
}
