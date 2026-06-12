<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // User management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',

            // Role management
            'view-roles',
            'create-roles',
            'edit-roles',
            'delete-roles',

            // Permission management
            'view-permissions',
            'create-permissions',

            // Attendance management
            'view-attendance',
            'manage-attendance',

            // Contract management
            'view-contracts',
            'create-contracts',
            'edit-contracts',
            'delete-contracts',

            // Setting management
            'manage-settings',

            // Leave management
            'request-leaves',
            'approve-leaves',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Clear cached permissions again after creation, before assigning them
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles and assign permissions

        // Employee Role
        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $employeeRole->syncPermissions([
            'view-attendance',
            'request-leaves',
        ]);

        // Manager Role
        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $managerRole->syncPermissions([
            'view-users',
            'view-attendance',
            'manage-attendance',
            'approve-leaves',
        ]);

        // HRD Role
        $hrdRole = Role::firstOrCreate(['name' => 'hrd', 'guard_name' => 'web']);
        $hrdRole->syncPermissions([
            'view-users',
            'view-contracts',
            'view-attendance',
            'manage-attendance',
            'approve-leaves',
        ]);

        // Admin Role
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        // Super Admin Role
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdminRole->syncPermissions($permissions);

        // Create Super Admin User if not exists
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@employee.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $adminUser->syncRoles([$superAdminRole]);

        // Seed default settings
        Setting::firstOrCreate(['key' => 'office_latitude'], ['value' => '-6.200000']);
        Setting::firstOrCreate(['key' => 'office_longitude'], ['value' => '106.816666']);
        Setting::firstOrCreate(['key' => 'office_radius'], ['value' => '100']);

        // Seed default contracts
        Contract::firstOrCreate(
            ['name' => 'WFO Standard Shift'],
            [
                'work_type' => 'WFO',
                'checkin_start' => '08:00:00',
                'checkin_end' => '08:15:00',
                'checkout_time' => '17:00:00',
            ]
        );

        Contract::firstOrCreate(
            ['name' => 'WFH Flexible Shift'],
            [
                'work_type' => 'WFH',
                'checkin_start' => '08:00:00',
                'checkin_end' => '09:00:00',
                'checkout_time' => '17:00:00',
            ]
        );

        Contract::firstOrCreate(
            ['name' => 'WFA Any Location Shift'],
            [
                'work_type' => 'WFA',
                'checkin_start' => '07:00:00',
                'checkin_end' => '10:00:00',
                'checkout_time' => '16:00:00',
            ]
        );
    }
}
