<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ---------------------------------------------------------------
        // Define all permissions grouped by resource
        // ---------------------------------------------------------------
        $modules = [
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            'permissions' => ['view', 'create', 'edit', 'delete'],
            'plans' => ['view', 'create', 'edit', 'delete'],
            'members' => ['view', 'create', 'edit', 'delete'],
            'payments' => ['view', 'create', 'edit', 'delete'],
            'attendances' => ['view', 'mark'],
            'push_notifications' => ['view', 'create', 'delete', 'resend'],
            'products' => ['view', 'create', 'edit', 'delete'],
            'dashboard' => ['view'],
        ];

        // 🟢 Unified Strategy: Seed only for the 'web' guard.
        // The User model is configured to use this guard for all contexts.
        $guard = 'web';

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$action} {$module}",
                    'guard_name' => $guard
                ]);
            }
        }

        // ---------------------------------------------------------------
        // Roles Setup
        // ---------------------------------------------------------------

        // 1. Super Admin
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => $guard]);

        // 2. Admin (Full access to all permissions)
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => $guard]);
        $admin->syncPermissions(Permission::where('guard_name', $guard)->get());

        // 3. Gym Owner (Management access but no Roles/Permissions management)
        $gymOwner = Role::firstOrCreate(['name' => 'gym_owner', 'guard_name' => $guard]);
        $gymOwner->syncPermissions(
            Permission::where('guard_name', $guard)
                ->whereIn('name', [
                    "view dashboard", "view users",
                    "view plans", "create plans", "edit plans", "delete plans",
                    "view members", "create members", "edit members", "delete members",
                    "view payments", "create payments", "edit payments", "delete payments",
                    "view attendances", "mark attendances",
                    "view push_notifications", "create push_notifications", "delete push_notifications", "resend push_notifications",
                ])->get()
        );

        // 4. Editor (Read + product management)
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => $guard]);
        $editor->syncPermissions([
            'view dashboard',
            'view products', 'create products', 'edit products',
        ]);

        // 5. Viewer (Read-only access)
        $viewer = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => $guard]);
        $viewer->syncPermissions(
            Permission::where('guard_name', $guard)
                ->whereIn('name', ["view dashboard", "view products", "view members", "view plans"])
                ->get()
        );

        // 6. Member (Base profile access)
        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => $guard]);
        $memberRole->syncPermissions([
            'view dashboard',
        ]);

        $this->command->info('✅ Unified roles and permissions seeded successfully.');
    }
}
