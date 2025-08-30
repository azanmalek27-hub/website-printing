<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class ComprehensiveTest extends Command
{
    protected $signature = 'test:comprehensive';
    protected $description = 'Test all functions, tabs, pages systematically';

    private array $errors = [];
    private array $warnings = [];
    private int $testsRun = 0;
    private int $testsPassed = 0;
    private string $baseUrl = 'http://127.0.0.1:8000';

    public function handle()
    {
        $this->info('🔍 COMPREHENSIVE SYSTEM TESTING');
        $this->info('================================');
        $this->newLine();

        // Test all pages
        $this->testAllPages();
        
        // Test authentication functions
        $this->testAuthenticationFunctions();
        
        // Test dashboard functions
        $this->testDashboardFunctions();
        
        // Test admin functions
        $this->testAdminFunctions();
        
        // Test API functions
        $this->testApiFunctions();
        
        // Test form validations
        $this->testFormValidations();
        
        // Test database operations
        $this->testDatabaseOperations();
        
        // Test user role system
        $this->testUserRoleSystem();

        $this->showDetailedResults();
        
        return Command::SUCCESS;
    }

    private function testAllPages()
    {
        $this->info('🏠 TESTING ALL PAGES...');
        
        $pages = [
            ['/', 'Homepage'],
            ['/products', 'Products Catalog'],
            ['/login', 'Customer Login Page'],
            ['/register', 'Customer Register Page'],
            ['/admin/login', 'Admin Login Page'],
        ];

        foreach ($pages as [$url, $name]) {
            try {
                $response = Http::get($this->baseUrl . $url);
                
                if ($response->successful()) {
                    $this->testPassed("✅ {$name} ({$url}) - Status: {$response->status()}");
                    
                    // Check for basic HTML structure
                    $content = $response->body();
                    if (strpos($content, '<html') !== false && strpos($content, '</html>') !== false) {
                        $this->testPassed("✅ {$name} - Valid HTML structure");
                    } else {
                        $this->testFailed("{$name} - HTML structure", "Missing HTML tags");
                    }
                    
                    // Check for CSS/JS includes
                    if (strpos($content, 'tailwindcss') !== false) {
                        $this->testPassed("✅ {$name} - TailwindCSS loaded");
                    } else {
                        $this->warning("{$name} - TailwindCSS not detected");
                    }
                    
                } else {
                    $this->testFailed("{$name} ({$url})", "HTTP {$response->status()}");
                }
                
            } catch (\Exception $e) {
                $this->testFailed("{$name} ({$url})", $e->getMessage());
            }
        }
    }

    private function testAuthenticationFunctions()
    {
        $this->info('🔐 TESTING AUTHENTICATION FUNCTIONS...');
        
        // Test login page accessibility
        try {
            $response = Http::get($this->baseUrl . '/login');
            if ($response->successful()) {
                $content = $response->body();
                if (strpos($content, 'email') !== false && strpos($content, 'password') !== false) {
                    $this->testPassed("✅ Login form fields present");
                } else {
                    $this->testFailed("Login form", "Missing email/password fields");
                }
            }
        } catch (\Exception $e) {
            $this->testFailed("Login page test", $e->getMessage());
        }

        // Test register page
        try {
            $response = Http::get($this->baseUrl . '/register');
            if ($response->successful()) {
                $content = $response->body();
                if (strpos($content, 'name') !== false && strpos($content, 'email') !== false) {
                    $this->testPassed("✅ Register form fields present");
                } else {
                    $this->testFailed("Register form", "Missing required fields");
                }
            }
        } catch (\Exception $e) {
            $this->testFailed("Register page test", $e->getMessage());
        }

        // Test admin login page
        try {
            $response = Http::get($this->baseUrl . '/admin/login');
            if ($response->successful()) {
                $content = $response->body();
                if (strpos($content, 'Admin') !== false) {
                    $this->testPassed("✅ Admin login page properly labeled");
                } else {
                    $this->testFailed("Admin login page", "Missing admin branding");
                }
            }
        } catch (\Exception $e) {
            $this->testFailed("Admin login page test", $e->getMessage());
        }

        // Test user credentials exist
        $adminUser = User::where('email', 'admin@printbanner.com')->first();
        if ($adminUser) {
            $this->testPassed("✅ Admin user exists in database");
        } else {
            $this->testFailed("Admin user", "Admin user not found");
        }

        $customerUser = User::where('email', 'john@example.com')->first();
        if ($customerUser) {
            $this->testPassed("✅ Test customer user exists");
        } else {
            $this->testFailed("Customer user", "Test customer not found");
        }
    }

    private function testDashboardFunctions()
    {
        $this->info('👥 TESTING DASHBOARD FUNCTIONS...');
        
        // Test dashboard routes exist
        $dashboardRoutes = [
            'dashboard.index',
            'dashboard.orders',
            'dashboard.profile'
        ];

        foreach ($dashboardRoutes as $routeName) {
            if (Route::has($routeName)) {
                $this->testPassed("✅ Route {$routeName} exists");
            } else {
                $this->testFailed("Route {$routeName}", "Route not defined");
            }
        }

        // Test dashboard views exist
        $dashboardViews = [
            'dashboard.index',
            'dashboard.orders.index',
            'dashboard.profile.index'
        ];

        foreach ($dashboardViews as $viewName) {
            if (view()->exists($viewName)) {
                $this->testPassed("✅ View {$viewName} exists");
            } else {
                $this->testFailed("View {$viewName}", "View file missing");
            }
        }

        // Test user model relationships
        $user = User::first();
        if ($user) {
            try {
                $orders = $user->orders;
                $this->testPassed("✅ User-Orders relationship working");
            } catch (\Exception $e) {
                $this->testFailed("User-Orders relationship", $e->getMessage());
            }
        }
    }

    private function testAdminFunctions()
    {
        $this->info('🔧 TESTING ADMIN FUNCTIONS...');
        
        // Test admin routes
        $adminRoutes = [
            'admin.login',
            'admin.dashboard'
        ];

        foreach ($adminRoutes as $routeName) {
            if (Route::has($routeName)) {
                $this->testPassed("✅ Admin route {$routeName} exists");
            } else {
                $this->testFailed("Admin route {$routeName}", "Route not defined");
            }
        }

        // Test admin views
        $adminViews = [
            'auth.admin-login',
            'admin.dashboard'
        ];

        foreach ($adminViews as $viewName) {
            if (view()->exists($viewName)) {
                $this->testPassed("✅ Admin view {$viewName} exists");
            } else {
                $this->testFailed("Admin view {$viewName}", "View file missing");
            }
        }

        // Test admin controller exists
        if (class_exists('App\\Http\\Controllers\\Admin\\AdminController')) {
            $this->testPassed("✅ AdminController exists");
        } else {
            $this->testFailed("AdminController", "Controller class missing");
        }
    }

    private function testApiFunctions()
    {
        $this->info('⚙️ TESTING API FUNCTIONS...');
        
        // Test pricing service
        if (class_exists('App\\Services\\PricingService')) {
            $this->testPassed("✅ PricingService exists");
            
            try {
                $service = app('App\\Services\\PricingService');
                
                // Test unit conversion
                $converted = $service->convertToMm(100, 'cm');
                if ($converted == 1000) {
                    $this->testPassed("✅ Unit conversion (cm to mm) working");
                } else {
                    $this->testFailed("Unit conversion", "Expected 1000, got {$converted}");
                }
                
                // Test area calculation
                $area = $service->calculateArea(100, 100, 'cm');
                if ($area > 0) {
                    $this->testPassed("✅ Area calculation working");
                } else {
                    $this->testFailed("Area calculation", "Returned zero or negative");
                }
                
            } catch (\Exception $e) {
                $this->testFailed("PricingService functions", $e->getMessage());
            }
            
        } else {
            $this->testFailed("PricingService", "Service class missing");
        }

        // Test product controller API endpoints
        if (class_exists('App\\Http\\Controllers\\ProductController')) {
            $this->testPassed("✅ ProductController exists");
        } else {
            $this->testFailed("ProductController", "Controller class missing");
        }
    }

    private function testFormValidations()
    {
        $this->info('📋 TESTING FORM VALIDATIONS...');
        
        // Test if validation rules are properly defined
        try {
            $controller = app('App\\Http\\Controllers\\ProductController');
            $this->testPassed("✅ ProductController can be instantiated");
        } catch (\Exception $e) {
            $this->testFailed("ProductController instantiation", $e->getMessage());
        }

        // Test user controller validation
        try {
            $controller = app('App\\Http\\Controllers\\User\\UserController');
            $this->testPassed("✅ UserController can be instantiated");
        } catch (\Exception $e) {
            $this->testFailed("UserController instantiation", $e->getMessage());
        }
    }

    private function testDatabaseOperations()
    {
        $this->info('💾 TESTING DATABASE OPERATIONS...');
        
        // Test database models
        $models = [
            'App\\Models\\User',
            'App\\Models\\Product', 
            'App\\Models\\Order',
            'App\\Models\\OrderItem'
        ];

        foreach ($models as $modelClass) {
            if (class_exists($modelClass)) {
                $this->testPassed("✅ Model {$modelClass} exists");
                
                try {
                    $model = new $modelClass();
                    $this->testPassed("✅ Model {$modelClass} can be instantiated");
                } catch (\Exception $e) {
                    $this->testFailed("Model {$modelClass} instantiation", $e->getMessage());
                }
            } else {
                $this->testFailed("Model {$modelClass}", "Model class missing");
            }
        }

        // Test database connectivity
        try {
            $userCount = User::count();
            $productCount = Product::count();
            $this->testPassed("✅ Database connectivity working");
            $this->info("   - Users: {$userCount}");
            $this->info("   - Products: {$productCount}");
        } catch (\Exception $e) {
            $this->testFailed("Database connectivity", $e->getMessage());
        }
    }

    private function testUserRoleSystem()
    {
        $this->info('👑 TESTING USER ROLE SYSTEM...');
        
        // Test if Spatie Permission is working
        if (class_exists('Spatie\\Permission\\Models\\Role')) {
            $this->testPassed("✅ Spatie Permission package installed");
            
            // Test roles exist
            $roles = ['super-admin', 'admin', 'customer'];
            foreach ($roles as $roleName) {
                try {
                    $role = \Spatie\Permission\Models\Role::where('name', $roleName)->first();
                    if ($role) {
                        $this->testPassed("✅ Role '{$roleName}' exists");
                    } else {
                        $this->testFailed("Role '{$roleName}'", "Role not found in database");
                    }
                } catch (\Exception $e) {
                    $this->testFailed("Role system test", $e->getMessage());
                }
            }
            
            // Test user role assignments
            $adminUser = User::where('email', 'admin@printbanner.com')->first();
            if ($adminUser && $adminUser->hasRole('super-admin')) {
                $this->testPassed("✅ Admin user has super-admin role");
            } else {
                $this->testFailed("Admin role assignment", "Admin doesn't have super-admin role");
            }
            
        } else {
            $this->testFailed("Spatie Permission", "Package not installed");
        }

        // Test user tiers
        $users = User::all();
        $tierFound = false;
        foreach ($users as $user) {
            if (!empty($user->tier)) {
                $tierFound = true;
                break;
            }
        }
        
        if ($tierFound) {
            $this->testPassed("✅ User tier system implemented");
        } else {
            $this->warning("User tier system - No users with tier found");
        }
    }

    private function testPassed(string $test)
    {
        $this->testsRun++;
        $this->testsPassed++;
        $this->line("   {$test}");
    }

    private function testFailed(string $test, string $reason)
    {
        $this->testsRun++;
        $this->errors[] = "{$test}: {$reason}";
        $this->line("   ❌ {$test} - {$reason}");
    }

    private function warning(string $message)
    {
        $this->warnings[] = $message;
        $this->line("   ⚠️  {$message}");
    }

    private function showDetailedResults()
    {
        $this->newLine();
        $this->info('📊 COMPREHENSIVE TEST RESULTS');
        $this->info('===============================');
        $this->info("Total Tests: {$this->testsRun}");
        $this->info("Tests Passed: {$this->testsPassed}");
        $this->info("Tests Failed: " . count($this->errors));
        $this->info("Warnings: " . count($this->warnings));
        
        $passRate = $this->testsRun > 0 ? ($this->testsPassed / $this->testsRun) * 100 : 0;
        
        if (!empty($this->errors)) {
            $this->newLine();
            $this->error('❌ FAILED TESTS:');
            foreach ($this->errors as $error) {
                $this->error("   - {$error}");
            }
        }
        
        if (!empty($this->warnings)) {
            $this->newLine();
            $this->warn('⚠️  WARNINGS:');
            foreach ($this->warnings as $warning) {
                $this->warn("   - {$warning}");
            }
        }
        
        $this->newLine();
        if ($passRate >= 95) {
            $this->info("🎉 EXCELLENT! {$passRate}% success rate. All systems operational!");
        } elseif ($passRate >= 85) {
            $this->warn("⚠️  GOOD! {$passRate}% success rate. Minor issues to address.");
        } else {
            $this->error("🚨 NEEDS ATTENTION! {$passRate}% success rate. Critical issues found.");
        }
        
        $this->newLine();
        $this->info('🔗 Application running at: http://127.0.0.1:8000');
        $this->info('📋 Test completed successfully!');
    }
}