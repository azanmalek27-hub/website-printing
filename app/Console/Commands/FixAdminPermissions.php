<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class FixAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:admin-permissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix admin user permissions for page management';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $this->info('🔧 Fixing admin permissions...');

            // Create or get manage-pages permission
            $permission = Permission::firstOrCreate(['name' => 'manage-pages']);
            $this->info('✅ Permission "manage-pages" created/found');

            // Create or get admin role
            $adminRole = Role::firstOrCreate(['name' => 'admin']);
            $this->info('✅ Role "admin" created/found');

            // Create or get super-admin role
            $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
            $this->info('✅ Role "super-admin" created/found');

            // Give roles the manage-pages permission
            $adminRole->givePermissionTo('manage-pages');
            $superAdminRole->givePermissionTo('manage-pages');
            $this->info('✅ Roles given "manage-pages" permission');

            // Find or create admin user
            $user = User::where('email', 'admin@localhost')->first();
            if (!$user) {
                $user = User::create([
                    'name' => 'Admin User',
                    'email' => 'admin@localhost',
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]);
                $this->info('✅ Admin user created');
            } else {
                $this->info('✅ Admin user found');
            }

            // Assign admin role to user (remove old roles first to avoid conflicts)
            $user->syncRoles(['admin']);
            $this->info('✅ User assigned "admin" role');

            // Check final permissions
            $this->info("\n=== USER PERMISSIONS ===");
            $this->info("User: {$user->name} ({$user->email})");
            $this->info("Roles: " . $user->roles->pluck('name')->implode(', '));
            $this->info("Permissions: " . $user->getAllPermissions()->pluck('name')->implode(', '));
            $this->info("Can manage-pages: " . ($user->can('manage-pages') ? 'YES' : 'NO'));

            $this->info("\n🎉 Admin permissions fixed successfully!");

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
