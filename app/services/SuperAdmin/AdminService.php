<?php

namespace App\services\SuperAdmin;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createAdmin(array $data): User
    {
       return DB::transaction(function () use ($data) {
        $admin = \App\Models\User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'phone'    => $data['phone'],
            'is_active' => true,
        ]);

        if (isset($data['role'])) {
$role = Role::where('name', $data['role'])->where('guard_name', 'web')->first();

    if ($role) {
        $admin->assignRole($role);
    }
}

        return $admin;
    });
    }

    /**
     * تحديث بيانات أدمن وصلاحياته
     */
    public function updateAdmin(User $admin, array $data): User
    {
        return DB::transaction(function () use ($admin, $data) {
            $admin->update(array_filter([
                'name'  => $data['name'] ?? $admin->name,
                'email' => $data['email'] ?? $admin->email,
                'password' => isset($data['password']) ? Hash::make($data['password']) : null,
            ]));

            // تحديث الأدوار (يمسح القديم ويضع الجديد)
            if (isset($data['role'])) {
                $admin->syncRoles($data['role']);
            }

            return $admin;
        });
    }

    /**
     * جلب كافة الأدوار المتاحة لعرضها في قائمة الاختيار
     */
    public function getAvailableRoles()
    {
        return Role::where('guard_name', 'web')->where('name', '!=', 'super_admin')->get();
       }
}
