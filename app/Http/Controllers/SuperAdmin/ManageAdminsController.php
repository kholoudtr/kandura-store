<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\CreateAdminRequest;
use App\services\SuperAdmin\AdminService;
use Spatie\Permission\Models\Role;

class ManageAdminsController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function index()
    {
        $admins = User::role(Role::where('guard_name', 'web')
            ->whereNotIn('name', ['super_admin', 'user'])
            ->pluck('name')
            ->toArray())
            ->latest()
            ->get();

        $roles = $this->adminService->getAvailableRoles();

        return view('SuperAdmin.create', compact('admins', 'roles'));
    }
    public function store(CreateAdminRequest $request)
    {
        $validated = $request->validated();

        $this->adminService->createAdmin($validated);


        return redirect()->route('super_admin.admins.index')
            ->with('success', 'تم إنشاء حساب الأدمن وتعيين المهام بنجاح');
    }

    public function show(User $admin)
    {
        return view('SuperAdmin.ShowAdmin', compact('admin'));
    }

    public function edit(User $admin)
    {
        $roles = Role::where('guard_name', 'web')->get();
        return view('SuperAdmin.EditAdmin', compact('admin', 'roles'));
    }
    public function update(Request $request, User $admin)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $admin->id,
        'phone' => 'nullable|string',
        'role' => 'required|exists:roles,name',
        'password' => 'nullable|min:6'
    ]);

    $admin->update(array_filter([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'password' => $request->filled('password') ? bcrypt($request->password) : null,
    ]));

    $admin->syncRoles([$request->role]);

    return redirect()->route('super_admin.admins.index')->with('success', 'تم تحديث بيانات المسؤول بنجاح');
}

    public function destroy(User $admin)
    {
        if ($admin->hasRole('super_admin')) {
            return redirect()->back()->with('error', 'لا يمكن حذف السوبر أدمن!');
        }

        $admin->delete();
        return redirect()->route('super_admin.admins.index')->with('success', 'تم حذف الأدمن بنجاح');
    }
}
