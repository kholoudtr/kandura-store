<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
       app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_has_permissions')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('model_has_permissions')->truncate();
        DB::table('roles')->truncate();
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        //GUEST PERMISSIONS
        $guestpermissions = [
            'view-design' , 'register' , 'login'
        ];
        foreach($guestpermissions as $perm){
             Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'api',
            ]);
        }
        $guest = Role::firstOrCreate(['name' => 'guest', 'guard_name' => 'api']);
        $guest->syncPermissions($guestpermissions);

        //USER PERMISSIONS
        $userpermissions = [
             // Profile
            'show_profile',
            'update_profile',
            'delete_profile',
            'logout',

            // Addresses
            'create_address',
            'update_address',
            'delete_address',
            'view_address',

            // Measurements
            // 'create_measurement',
            // 'update_measurement',
            // 'delete_measurement',

            // Designs
            'create_design',
            'update_design',
            'delete_design',
            'view_my_designs',
            'browse_others_designs',

            // Orders
            'create_order',
            'view_my_orders',
            'pay_order',

            // Wallet
            'view_wallet',
            'view_wallet_transactions',

            // Reviews
            'create_review',
            'view_reviews',

            // Notifications
            'view_notifications',

            // Invoice
            'view_invoices',
            'get_pdf_invoice',
        ];
        foreach($userpermissions as $perm){
            Permission::firstOrCreate(['name' => $perm , 'guard_name' => 'api']);
        }
        $user = Role::firstOrCreate(['name' => 'user' ,'guard_name' => 'api']);
        $user->syncPermissions($userpermissions);


        // --- ADMIN SUB-ROLES PERMISSIONS (web) ---

        // 1 (Content Manager)
        $contentManagerPerms = [
            'view_design_admin', 'manage_design_option',
        ];

        // 2.  (Operations Manager)
        $opsManagerPerms = [
            'view_users', 'view_orders_admin', 'change_order_status',
            'view_reviews', 'approve_review', 'reject_review', 'send_notifications'
        ];

        // 3.  (Financial Admin)
        $financialAdminPerms = [
            'create_coupon', 'update_coupon', 'delete_coupon',
            'add_wallet_balance', 'withdraw_wallet_balance'
        ];

        $allStaffPermissions = array_unique(array_merge($contentManagerPerms, $opsManagerPerms, $financialAdminPerms));

        foreach ($allStaffPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        Role::create(['name' => 'content_manager', 'guard_name' => 'web'])->givePermissionTo($contentManagerPerms);
        Role::create(['name' => 'operations_manager', 'guard_name' => 'web'])->givePermissionTo($opsManagerPerms);
        Role::create(['name' => 'financial_admin', 'guard_name' => 'web'])->givePermissionTo($financialAdminPerms);

        Role::create(['name' => 'admin', 'guard_name' => 'web'])->givePermissionTo($allStaffPermissions);

        // --- SUPER ADMIN (web) ---
        $superAdminOnlyPermissions = [
            'view_admin', 'add_admin', 'edit_admin', 'delete_admin',
            'manage_system_settings', 'view_reports', 'view_statistics',
            'manage_roles', 'manage_permissions',
        ];

        foreach($superAdminOnlyPermissions as $perm){
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $superAdminFullPower = array_merge($superAdminOnlyPermissions, $allStaffPermissions);
        Role::create(['name' => 'super_admin', 'guard_name' => 'web'])->givePermissionTo($superAdminFullPower);

    }
}


