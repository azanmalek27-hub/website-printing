<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Services\PricingService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SystemTest extends Command
{
    protected $signature = 'test:system';
    protected $description = 'Run comprehensive system tests and report issues';

    private array $errors = [];
    private array $warnings = [];
    private int $testsRun = 0;
    private int $testsPassed = 0;

    public function handle()
    {
        $this->info('🚀 Running Comprehensive System Tests...');
        $this->newLine();

        // Test Database Connectivity
        $this->testDatabaseConnectivity();
        
        // Test Models
        $this->testModels();
        
        // Test Routes
        $this->testRoutes();
        
        // Test Controllers
        $this->testControllers();
        
        // Test Services
        $this->testServices();
        
        // Test Views
        $this->testViews();
        
        // Test Authentication
        $this->testAuthentication();
        
        // Show Results
        $this->showResults();
        
        return Command::SUCCESS;
    }

    private function testDatabaseConnectivity()
    {
        $this->info('📊 Testing Database Connectivity...');
        
        try {
            DB::connection()->getPdo();
            $this->testPassed('Database connection');
            
            // Test basic queries
            $userCount = User::count();
            $productCount = Product::count();
            
            $this->info("   - Users in database: {$userCount}");
            $this->info("   - Products in database: {$productCount}");
            
            if ($userCount === 0) {
                $this->warning('No users found in database');
            }
            
            if ($productCount === 0) {
                $this->warning('No products found in database');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Database connection', $e->getMessage());
        }
    }

    private function testModels()
    {
        $this->info('🏗️ Testing Models...');
        
        $models = [
            'User' => \App\Models\User::class,
            'Product' => \App\Models\Product::class,
            'Order' => \App\Models\Order::class,
            'OrderItem' => \App\Models\OrderItem::class,
        ];
        
        foreach ($models as $name => $class) {
            try {
                if (!class_exists($class)) {
                    $this->testFailed("Model {$name}", "Class does not exist");
                    continue;
                }
                
                $model = new $class();
                $table = $model->getTable();
                
                // Test if table exists
                if (!DB::getSchemaBuilder()->hasTable($table)) {
                    $this->testFailed("Model {$name}", "Table '{$table}' does not exist");
                    continue;
                }
                
                $this->testPassed("Model {$name}");
                
            } catch (\Exception $e) {
                $this->testFailed("Model {$name}", $e->getMessage());
            }
        }
    }

    private function testRoutes()
    {
        $this->info('🛣️ Testing Routes...');
        
        $routes = collect(Route::getRoutes())->map(function($route) {
            return [
                'uri' => $route->uri(),
                'methods' => $route->methods(),
                'name' => $route->getName(),
                'action' => $route->getActionName(),
            ];
        });
        
        $criticalRoutes = [
            '/',
            'login',
            'register',
            'admin/login',
            'admin/dashboard',
            'dashboard',
            'products',
            'logout',
        ];
        
        foreach ($criticalRoutes as $uri) {
            $found = $routes->firstWhere('uri', $uri);
            if ($found) {
                $this->testPassed("Route {$uri}");
            } else {
                $this->testFailed("Route {$uri}", "Route not found");
            }
        }
        
        $this->info("   Total routes: " . $routes->count());
    }

    private function testControllers()
    {
        $this->info('🎮 Testing Controllers...');
        
        $controllers = [
            'LoginController' => \App\Http\Controllers\Auth\LoginController::class,
            'RegisterController' => \App\Http\Controllers\Auth\RegisterController::class,
            'AdminController' => \App\Http\Controllers\Admin\AdminController::class,
            'UserController' => \App\Http\Controllers\User\UserController::class,
            'ProductController' => \App\Http\Controllers\ProductController::class,
        ];
        
        foreach ($controllers as $name => $class) {
            try {
                if (!class_exists($class)) {
                    $this->testFailed("Controller {$name}", "Class does not exist");
                    continue;
                }
                
                $reflection = new \ReflectionClass($class);
                if (!$reflection->isInstantiable()) {
                    $this->testFailed("Controller {$name}", "Class is not instantiable");
                    continue;
                }
                
                $this->testPassed("Controller {$name}");
                
            } catch (\Exception $e) {
                $this->testFailed("Controller {$name}", $e->getMessage());
            }
        }
    }

    private function testServices()
    {
        $this->info('⚙️ Testing Services...');
        
        try {
            $pricingService = app(PricingService::class);
            
            // Test basic pricing calculation
            $product = Product::first();
            if ($product) {
                $pricing = $pricingService->calculatePrice($product, [
                    'width' => 100,
                    'height' => 70,
                    'unit' => 'cm',
                    'quantity' => 1,
                    'material' => 'vinyl',
                    'lamination' => false
                ]);
                
                if (isset($pricing['pricing']['final_total'])) {
                    $this->testPassed('PricingService calculation');
                } else {
                    $this->testFailed('PricingService calculation', 'Invalid pricing structure');
                }
            } else {
                $this->warning('No products available for pricing test');
            }
            
            // Test unit conversion
            $converted = $pricingService->convertToMm(100, 'cm');
            if ($converted == 1000) {
                $this->testPassed('PricingService unit conversion');
            } else {
                $this->testFailed('PricingService unit conversion', "Expected 1000, got {$converted}");
            }
            
        } catch (\Exception $e) {
            $this->testFailed('PricingService', $e->getMessage());
        }
    }

    private function testViews()
    {
        $this->info('👁️ Testing Views...');
        
        $views = [
            'welcome',
            'auth.login',
            'auth.register',
            'auth.admin-login',
            'admin.dashboard',
            'dashboard.index',
            'products.index',
        ];
        
        foreach ($views as $view) {
            try {
                if (view()->exists($view)) {
                    $this->testPassed("View {$view}");
                } else {
                    $this->testFailed("View {$view}", "View file does not exist");
                }
            } catch (\Exception $e) {
                $this->testFailed("View {$view}", $e->getMessage());
            }
        }
    }

    private function testAuthentication()
    {
        $this->info('🔐 Testing Authentication...');
        
        try {
            // Check if admin users exist
            $superAdmin = User::where('email', 'admin@printbanner.com')->first();
            if ($superAdmin && $superAdmin->hasRole('super-admin')) {
                $this->testPassed('Super Admin user');
            } else {
                $this->testFailed('Super Admin user', 'User does not exist or role not assigned');
            }
            
            $admin = User::where('email', 'manager@printbanner.com')->first();
            if ($admin && $admin->hasRole('admin')) {
                $this->testPassed('Admin user');
            } else {
                $this->testFailed('Admin user', 'User does not exist or role not assigned');
            }
            
            $customer = User::where('email', 'john@example.com')->first();
            if ($customer && $customer->hasRole('customer')) {
                $this->testPassed('Customer user');
            } else {
                $this->testFailed('Customer user', 'User does not exist or role not assigned');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Authentication system', $e->getMessage());
        }
    }

    private function testPassed(string $test)
    {
        $this->testsRun++;
        $this->testsPassed++;
        $this->line("   ✅ {$test}");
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

    private function showResults()
    {
        $this->newLine();
        $this->info('📊 Test Results Summary');
        $this->info('========================');
        $this->info("Tests Run: {$this->testsRun}");
        $this->info("Tests Passed: {$this->testsPassed}");
        $this->info("Tests Failed: " . count($this->errors));
        $this->info("Warnings: " . count($this->warnings));
        
        if (!empty($this->errors)) {
            $this->newLine();
            $this->error('❌ ERRORS FOUND:');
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
        
        if (empty($this->errors)) {
            $this->newLine();
            $this->info('🎉 All critical tests passed! System is healthy.');
        } else {
            $this->newLine();
            $this->error('🚨 System has issues that need to be fixed.');
        }
    }
}