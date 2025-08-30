<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users', 
            'edit users',
            'delete users',
            'manage user tokens',
            
            // Product management
            'view products',
            'create products',
            'edit products', 
            'delete products',
            
            // Order management
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'manage order status',
            'view all orders',
            
            // Artwork management
            'view artworks',
            'upload artworks',
            'approve artworks',
            'reject artworks',
            
            // Invoice management
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'view all invoices',
            
            // Payment management
            'view payments',
            'process payments',
            'refund payments',
            
            // Pricing management
            'view pricing',
            'edit pricing',
            'manage price rules',
            
            // Announcement management
            'view announcements',
            'create announcements',
            'edit announcements',
            'delete announcements',
            'send announcements',
            
            // Report management
            'view reports',
            'export reports',
            
            // System administration
            'view audit logs',
            'manage system settings',
            'backup system',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::create(['name' => 'super-admin']);
        $adminRole = Role::create(['name' => 'admin']);
        $staffRole = Role::create(['name' => 'staff']);
        $customerRole = Role::create(['name' => 'customer']);

        // Assign permissions to roles
        $superAdminRole->givePermissionTo(Permission::all());
        $adminRole->givePermissionTo(Permission::all());

        $staffRole->givePermissionTo([
            'view orders',
            'edit orders',
            'manage order status',
            'view all orders',
            'view artworks',
            'approve artworks',
            'reject artworks',
            'view invoices',
            'create invoices',
            'view all invoices',
            'view payments',
            'process payments',
            'view announcements',
            'view reports',
        ]);

        $customerRole->givePermissionTo([
            'view orders',
            'create orders',
            'view artworks',
            'upload artworks',
            'view invoices',
            'view payments',
        ]);
    }
}