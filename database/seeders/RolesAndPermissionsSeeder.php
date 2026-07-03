<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage categories',
            'manage priorities',
            'manage statuses',
            'create tickets',
            'view tickets',
            'edit tickets',
            'delete tickets',
            'assign tickets',
            'add comments',
            'add internal notes',
            'view activity logs',
            'view reports',
            'access api'
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Create Roles and assign permissions
        
        // Administrator
        $adminRole = Role::findOrCreate('Administrator');
        $adminRole->givePermissionTo(Permission::all());

        // Support Agent
        $agentRole = Role::findOrCreate('Support Agent');
        $agentRole->givePermissionTo([
            'view tickets',
            'edit tickets',
            'assign tickets',
            'add comments',
            'add internal notes',
            'view activity logs'
        ]);

        // Customer
        $customerRole = Role::findOrCreate('Customer');
        $customerRole->givePermissionTo([
            'create tickets',
            'view tickets',
            'add comments'
        ]);

        // Seed Users
        
        // Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@helpdesk.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($adminRole);

        // Agent User
        $agent = User::firstOrCreate(
            ['email' => 'agent@helpdesk.com'],
            [
                'name' => 'Support Agent 1',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $agent->assignRole($agentRole);

        // Customer User
        $customer = User::firstOrCreate(
            ['email' => 'customer@helpdesk.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $customer->assignRole($customerRole);
    }
}
