<?php

namespace Database\Seeders;

use App\Models\PageStatus;
use App\Models\PageAction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have the required permissions and roles
        $this->ensurePermissionsAndRoles();

        // Create or get admin user
        $adminUser = $this->createAdminUser();

        // Create sample pages based on actual routes in the system
        $this->createSystemPages($adminUser);

        // Create some demo pages with actions
        $this->createDemoPages($adminUser);

        $this->command->info('PageSeeder completed successfully!');
    }

    private function ensurePermissionsAndRoles(): void
    {
        // Create permission if it doesn't exist
        if (!Permission::where('name', 'manage-pages')->exists()) {
            Permission::create(['name' => 'manage-pages']);
        }

        // Create roles if they don't exist
        if (!Role::where('name', 'super-admin')->exists()) {
            $superAdminRole = Role::create(['name' => 'super-admin']);
            $superAdminRole->givePermissionTo('manage-pages');
        }

        if (!Role::where('name', 'admin')->exists()) {
            $adminRole = Role::create(['name' => 'admin']);
            $adminRole->givePermissionTo('manage-pages');
        }
    }

    private function createAdminUser(): User
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole('super-admin')) {
            $user->assignRole('super-admin');
        }

        return $user;
    }

    private function createSystemPages(User $adminUser): void
    {
        $systemPages = [
            [
                'route_name' => 'welcome',
                'page_url' => '/',
                'page_title' => 'Homepage',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.bunting',
                'page_url' => '/products/inkjet-printing/bunting',
                'page_title' => 'Inkjet Printing - Bunting',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.banner',
                'page_url' => '/products/inkjet-printing/banner',
                'page_title' => 'Inkjet Printing - Banner',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.backdrop',
                'page_url' => '/products/inkjet-printing/backdrop',
                'page_title' => 'Inkjet Printing - Backdrop',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.billboard',
                'page_url' => '/products/inkjet-printing/billboard',
                'page_title' => 'Inkjet Printing - Billboard',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.poster',
                'page_url' => '/products/inkjet-printing/poster',
                'page_title' => 'Inkjet Printing - Poster',
                'status' => 'active'
            ],
            [
                'route_name' => 'products.inkjet.sticker',
                'page_url' => '/products/inkjet-printing/sticker',
                'page_title' => 'Inkjet Printing - Sticker',
                'status' => 'active'
            ],
            [
                'route_name' => 'contact',
                'page_url' => '/contact',
                'page_title' => 'Contact Us',
                'status' => 'active'
            ],
            [
                'route_name' => 'user-guide',
                'page_url' => '/user-guide',
                'page_title' => 'User Guide',
                'status' => 'active'
            ],
            [
                'route_name' => 'templates',
                'page_url' => '/templates',
                'page_title' => 'Templates',
                'status' => 'active'
            ]
        ];

        foreach ($systemPages as $pageData) {
            PageStatus::updateOrCreate(
                [
                    'route_name' => $pageData['route_name'],
                    'page_url' => $pageData['page_url']
                ],
                [
                    'page_title' => $pageData['page_title'],
                    'status' => $pageData['status'],
                    'is_managed' => false
                ]
            );
        }

        $this->command->info('Created ' . count($systemPages) . ' system pages.');
    }

    private function createDemoPages(User $adminUser): void
    {
        // Create some managed pages with different statuses
        $demoPages = [
            [
                'route_name' => 'maintenance.example',
                'page_url' => '/maintenance-example',
                'page_title' => 'Maintenance Example Page',
                'status' => 'maintenance',
                'is_managed' => true,
                'message' => 'This page is currently under maintenance for system upgrades.',
                'blocked_by' => $adminUser->id,
                'blocked_at' => now()->subDays(2)
            ],
            [
                'route_name' => 'construction.example',
                'page_url' => '/construction-example',
                'page_title' => 'Under Construction Page',
                'status' => 'construction',
                'is_managed' => true,
                'message' => 'This page is under construction. New features coming soon!',
                'blocked_by' => $adminUser->id,
                'blocked_at' => now()->subDays(5)
            ],
            [
                'route_name' => 'blocked.example',
                'page_url' => '/blocked-example',
                'page_title' => 'Blocked Example Page',
                'status' => 'blocked',
                'is_managed' => true,
                'message' => 'Access to this page has been restricted due to security reasons.',
                'blocked_by' => $adminUser->id,
                'blocked_at' => now()->subDays(1)
            ],
            [
                'route_name' => 'archived.example',
                'page_url' => '/archived-example',
                'page_title' => 'Archived Example Page',
                'status' => 'archived',
                'is_managed' => true,
                'message' => 'This page has been archived and is no longer active.',
                'blocked_by' => $adminUser->id,
                'blocked_at' => now()->subWeeks(2)
            ]
        ];

        $createdPages = [];
        foreach ($demoPages as $pageData) {
            $page = PageStatus::create($pageData);
            $createdPages[] = $page;
        }

        // Create page actions for these demo pages
        $this->createPageActions($createdPages, $adminUser);

        $this->command->info('Created ' . count($demoPages) . ' demo managed pages.');
    }

    private function createPageActions(array $pages, User $adminUser): void
    {
        $actionCount = 0;

        foreach ($pages as $page) {
            // Create initial activation action
            PageAction::create([
                'page_id' => $page->id,
                'action' => 'activate',
                'performed_by' => $adminUser->id,
                'notes' => 'Page initially created and activated',
                'previous_data' => null,
                'new_data' => [
                    'status' => 'active',
                    'is_managed' => false
                ],
                'created_at' => now()->subWeeks(3)
            ]);
            $actionCount++;

            // Create the current status action
            if ($page->status !== 'active') {
                $actionMap = [
                    'maintenance' => 'maintenance',
                    'construction' => 'construction',
                    'blocked' => 'block',
                    'archived' => 'archive'
                ];

                $action = $actionMap[$page->status] ?? 'block';

                PageAction::create([
                    'page_id' => $page->id,
                    'action' => $action,
                    'performed_by' => $adminUser->id,
                    'notes' => "Changed page status to {$page->status} for demonstration purposes",
                    'previous_data' => [
                        'status' => 'active',
                        'is_managed' => false
                    ],
                    'new_data' => [
                        'status' => $page->status,
                        'is_managed' => true,
                        'blocked_by' => $adminUser->id,
                        'blocked_at' => $page->blocked_at
                    ],
                    'created_at' => $page->blocked_at ?? now()
                ]);
                $actionCount++;
            }
        }

        $this->command->info("Created {$actionCount} page actions for audit trail.");
    }
}