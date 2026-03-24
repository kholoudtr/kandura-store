<?php

namespace App\services\SuperAdmin;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createRole(string $name, array $permissions)
    {
        $role = Role::create(['name' => $name, 'guard_name' => 'web']);

        $role->syncPermissions($permissions);

        return $role;
    }

    public function getAllPermissions()
    {
        return Permission::where('guard_name', 'web')->get();
    }

}
