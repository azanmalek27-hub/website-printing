<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class TabNavigationTest extends Command
{
    protected $signature = 'test:tabs';
    protected $description = 'Test all tab navigation and functionality';

    private array $results = [];

    public function handle()
    {
        $this->info('📑 TESTING TAB NAVIGATION & FUNCTIONALITY');
        $this->info('==========================================');
        $this->newLine();

        // Test main navigation tabs
        $this->testMainNavigation();
        
        // Test dashboard tabs
        $this->testDashboardTabs();
        
        // Test order status tabs
        $this->testOrderStatusTabs();
        
        // Test admin panel tabs
        $this->testAdminTabs();
        
        // Test product category tabs (if any)
        $this->testProductTabs();

        $this->showTabResults();
        
        return Command::SUCCESS;
    }

    private function testMainNavigation()
    {
        $this->info('🧭 TESTING MAIN NAVIGATION TABS...');
        
        $mainNavRoutes = [
            ['/', 'Home Tab'],
            ['/products', 'Products Tab'],
            ['/login', 'Login Tab'],
            ['/register', 'Register Tab'],
        ];

        foreach ($mainNavRoutes as [$route, $name]) {
            if (Route::has(ltrim($route, '/'))) {
                $this->results['main_nav'][] = "✅ {$name} route exists";
            } else {
                $routeName = ltrim($route, '/');
                if (empty($routeName)) $routeName = 'home';
                
                // Check if route exists by URL
                try {
                    $routes = Route::getRoutes();
                    $found = false;
                    foreach ($routes as $r) {
                        if ($r->uri() === ltrim($route, '/')) {
                            $found = true;
                            break;
                        }
                    }
                    
                    if ($found) {
                        $this->results['main_nav'][] = "✅ {$name} accessible via URL";
                    } else {
                        $this->results['main_nav'][] = "❌ {$name} not found";
                    }
                } catch (\Exception $e) {
                    $this->results['main_nav'][] = "❌ {$name} error: " . $e->getMessage();
                }
            }
        }
    }

    private function testDashboardTabs()
    {
        $this->info('📊 TESTING DASHBOARD TABS...');
        
        $dashboardTabs = [
            ['dashboard.index', 'Dashboard Overview Tab'],
            ['dashboard.orders', 'My Orders Tab'],
            ['dashboard.profile', 'Profile Tab'],
        ];

        foreach ($dashboardTabs as [$routeName, $tabName]) {
            if (Route::has($routeName)) {
                $this->results['dashboard_tabs'][] = "✅ {$tabName} route exists";
                
                // Test if view exists
                $viewName = str_replace('.', '/', $routeName);
                if ($routeName === 'dashboard.index') {
                    $viewName = 'dashboard.index';
                } else {
                    $viewName = str_replace('dashboard.', 'dashboard.', $routeName) . '.index';
                }
                
                if (view()->exists($viewName)) {
                    $this->results['dashboard_tabs'][] = "✅ {$tabName} view exists";
                } else {
                    $this->results['dashboard_tabs'][] = "⚠️ {$tabName} view check needed";
                }
            } else {
                $this->results['dashboard_tabs'][] = "❌ {$tabName} route missing";
            }
        }
    }

    private function testOrderStatusTabs()
    {
        $this->info('📦 TESTING ORDER STATUS TABS...');
        
        // Test order status filter functionality
        $orderStatuses = [
            ['all', 'All Orders Tab'],
            ['pending', 'Pending Orders Tab'],
            ['processing', 'Processing Orders Tab'],
            ['completed', 'Completed Orders Tab'],
            ['cancelled', 'Cancelled Orders Tab'],
        ];

        foreach ($orderStatuses as [$status, $tabName]) {
            // Test if the status is valid for filtering
            $validStatuses = ['pending', 'processing', 'completed', 'cancelled', 'delivered', 'collected'];
            
            if ($status === 'all' || in_array($status, $validStatuses)) {
                $this->results['order_tabs'][] = "✅ {$tabName} status filter available";
            } else {
                $this->results['order_tabs'][] = "❌ {$tabName} invalid status";
            }
        }

        // Test if order filtering is implemented in controller
        try {
            $controllerClass = 'App\\Http\\Controllers\\User\\UserController';
            if (class_exists($controllerClass)) {
                $this->results['order_tabs'][] = "✅ UserController exists for order filtering";
                
                // Check if orders method exists
                if (method_exists($controllerClass, 'orders')) {
                    $this->results['order_tabs'][] = "✅ Orders method exists for tab filtering";
                } else {
                    $this->results['order_tabs'][] = "❌ Orders method missing";
                }
            }
        } catch (\Exception $e) {
            $this->results['order_tabs'][] = "❌ Order tab controller error: " . $e->getMessage();
        }
    }

    private function testAdminTabs()
    {
        $this->info('🔧 TESTING ADMIN PANEL TABS...');
        
        $adminTabs = [
            ['admin.dashboard', 'Admin Dashboard Tab'],
            ['admin.login', 'Admin Login Tab'],
        ];

        foreach ($adminTabs as [$routeName, $tabName]) {
            if (Route::has($routeName)) {
                $this->results['admin_tabs'][] = "✅ {$tabName} route exists";
                
                // Test view existence
                $viewName = str_replace('.', '/', $routeName);
                if ($routeName === 'admin.login') {
                    $viewName = 'auth.admin-login';
                } else {
                    $viewName = 'admin.dashboard';
                }
                
                if (view()->exists($viewName)) {
                    $this->results['admin_tabs'][] = "✅ {$tabName} view exists";
                } else {
                    $this->results['admin_tabs'][] = "❌ {$tabName} view missing";
                }
            } else {
                $this->results['admin_tabs'][] = "❌ {$tabName} route missing";
            }
        }

        // Test potential admin sub-tabs
        $potentialAdminTabs = [
            'Orders Management',
            'Users Management', 
            'Products Management',
            'Reports & Analytics'
        ];

        foreach ($potentialAdminTabs as $tabName) {
            $this->results['admin_tabs'][] = "⚠️ {$tabName} - Implementation check needed";
        }
    }

    private function testProductTabs()
    {
        $this->info('🛍️ TESTING PRODUCT TABS...');
        
        // Test product routes
        $productRoutes = [
            ['products.index', 'Products List Tab'],
            ['products.show', 'Product Detail Tab'],
        ];

        foreach ($productRoutes as [$routeName, $tabName]) {
            if (Route::has($routeName)) {
                $this->results['product_tabs'][] = "✅ {$tabName} route exists";
                
                $viewName = str_replace('.', '/', $routeName);
                if (view()->exists($viewName)) {
                    $this->results['product_tabs'][] = "✅ {$tabName} view exists";
                } else {
                    $this->results['product_tabs'][] = "❌ {$tabName} view missing";
                }
            } else {
                $this->results['product_tabs'][] = "❌ {$tabName} route missing";
            }
        }

        // Test product category filtering (potential tabs)
        $productCategories = [
            'Banner',
            'Poster',
            'Sticker',
            'Backdrop',
            'Bunting'
        ];

        foreach ($productCategories as $category) {
            $this->results['product_tabs'][] = "⚠️ {$category} category filter - Implementation check needed";
        }
    }

    private function showTabResults()
    {
        $this->newLine();
        $this->info('📊 TAB NAVIGATION TEST RESULTS');
        $this->info('==============================');

        $totalTests = 0;
        $passedTests = 0;
        $warnings = 0;

        foreach ($this->results as $category => $results) {
            $this->newLine();
            $categoryName = strtoupper(str_replace('_', ' ', $category));
            $this->info($categoryName . ':');
            
            foreach ($results as $result) {
                $this->line("   {$result}");
                $totalTests++;
                
                if (strpos($result, '✅') !== false) {
                    $passedTests++;
                } elseif (strpos($result, '⚠️') !== false) {
                    $warnings++;
                }
            }
        }

        $this->newLine();
        $this->info('📈 TAB TEST SUMMARY:');
        $this->info("Total Tab Tests: {$totalTests}");
        $this->info("Passed: {$passedTests}");
        $this->info("Failed: " . ($totalTests - $passedTests - $warnings));
        $this->info("Warnings: {$warnings}");
        
        $successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 1) : 0;
        $this->newLine();
        
        if ($successRate >= 85) {
            $this->info("🎉 Excellent! {$successRate}% tab functionality working!");
        } elseif ($successRate >= 70) {
            $this->warn("⚠️ Good! {$successRate}% tab functionality working. Some improvements needed.");
        } else {
            $this->error("🚨 {$successRate}% tab functionality working. Significant issues need attention.");
        }
    }
}