<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Product;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdvancedTest extends Command
{
    protected $signature = 'test:advanced';
    protected $description = 'Run advanced functionality tests';

    private array $errors = [];
    private array $warnings = [];
    private int $testsRun = 0;
    private int $testsPassed = 0;

    public function handle()
    {
        $this->info('🔬 Running Advanced Functionality Tests...');
        $this->newLine();

        // Test Product Pricing API
        $this->testProductPricing();
        
        // Test Size Conversion API
        $this->testSizeConversion();
        
        // Test Authentication Functions
        $this->testAuthentication();
        
        // Test Form Validations
        $this->testFormValidations();
        
        // Test Database Relationships
        $this->testDatabaseRelationships();
        
        // Test Missing Views
        $this->testMissingViews();
        
        // Show Results
        $this->showResults();
        
        return Command::SUCCESS;
    }

    private function testProductPricing()
    {
        $this->info('💰 Testing Product Pricing...');
        
        try {
            $product = Product::first();
            if (!$product) {
                $this->testFailed('Product Pricing', 'No products available for testing');
                return;
            }
            
            $controller = new ProductController(app(\App\Services\PricingService::class));
            
            // Create mock request
            $request = new Request();
            $request->merge([
                'width' => 100,
                'height' => 70,
                'unit' => 'cm',
                'quantity' => 1,
                'material' => 'vinyl',
                'lamination' => false,
            ]);
            
            // Test calculate price
            $response = $controller->calculatePrice($request, $product);
            $data = json_decode($response->getContent(), true);
            
            if (isset($data['success']) && $data['success'] && isset($data['pricing'])) {
                $this->testPassed('Product pricing calculation');
                
                // Check pricing structure
                if (isset($data['pricing']['pricing']['final_total'])) {
                    $this->testPassed('Pricing structure completeness');
                } else {
                    $this->testFailed('Pricing structure', 'Missing final_total field');
                }
                
                if (isset($data['delivery'])) {
                    $this->testPassed('Delivery estimation');
                } else {
                    $this->testFailed('Delivery estimation', 'Missing delivery information');
                }
            } else {
                $this->testFailed('Product pricing calculation', 'Invalid response structure');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Product Pricing', $e->getMessage());
        }
    }

    private function testSizeConversion()
    {
        $this->info('📏 Testing Size Conversion...');
        
        try {
            $controller = new ProductController(app(\App\Services\PricingService::class));
            
            // Test conversion
            $request = new Request();
            $request->merge([
                'value' => 100,
                'from_unit' => 'cm',
                'to_unit' => 'mm',
            ]);
            
            $response = $controller->convertSize($request);
            $data = json_decode($response->getContent(), true);
            
            if (isset($data['success']) && $data['success'] && $data['converted_value'] == 1000) {
                $this->testPassed('Size conversion API');
            } else {
                $this->testFailed('Size conversion API', 'Incorrect conversion result');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Size Conversion', $e->getMessage());
        }
    }

    private function testAuthentication()
    {
        $this->info('🔐 Testing Authentication Functions...');
        
        try {
            // Test admin user authentication
            $admin = User::where('email', 'admin@printbanner.com')->first();
            if ($admin && Hash::check('admin123', $admin->password)) {
                $this->testPassed('Admin password verification');
            } else {
                $this->testFailed('Admin password verification', 'Password hash mismatch');
            }
            
            // Test customer user authentication
            $customer = User::where('email', 'john@example.com')->first();
            if ($customer && Hash::check('password123', $customer->password)) {
                $this->testPassed('Customer password verification');
            } else {
                $this->testFailed('Customer password verification', 'Password hash mismatch');
            }
            
            // Test role assignments
            if ($admin && $admin->hasRole('super-admin')) {
                $this->testPassed('Admin role assignment');
            } else {
                $this->testFailed('Admin role assignment', 'Super-admin role not assigned');
            }
            
            if ($customer && $customer->hasRole('customer')) {
                $this->testPassed('Customer role assignment');
            } else {
                $this->testFailed('Customer role assignment', 'Customer role not assigned');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Authentication Functions', $e->getMessage());
        }
    }

    private function testFormValidations()
    {
        $this->info('📋 Testing Form Validations...');
        
        try {
            // Test product pricing validation
            $controller = new ProductController(app(\App\Services\PricingService::class));
            $product = Product::first();
            
            if ($product) {
                // Test with invalid data
                $request = new Request();
                $request->merge([
                    'width' => -1, // Invalid
                    'height' => 'invalid', // Invalid
                    'unit' => 'invalid', // Invalid
                    'quantity' => -1, // Invalid
                    'material' => '', // Invalid
                ]);
                
                try {
                    $response = $controller->calculatePrice($request, $product);
                    $this->testFailed('Price validation', 'Should have failed with invalid data');
                } catch (\Illuminate\Validation\ValidationException $e) {
                    $this->testPassed('Price validation');
                } catch (\Exception $e) {
                    $this->testFailed('Price validation', 'Wrong type of error: ' . $e->getMessage());
                }
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Form Validations', $e->getMessage());
        }
    }

    private function testDatabaseRelationships()
    {
        $this->info('🔗 Testing Database Relationships...');
        
        try {
            // Test User-Order relationship
            $user = User::first();
            if ($user) {
                $orders = $user->orders;
                $this->testPassed('User-Order relationship');
                $this->info("   - User has {$orders->count()} orders");
            }
            
            // Test Product relationships
            $product = Product::first();
            if ($product) {
                // Test if we can access relationships without errors
                $orderItems = $product->orderItems;
                $this->testPassed('Product-OrderItem relationship');
            }
            
        } catch (\Exception $e) {
            $this->testFailed('Database Relationships', $e->getMessage());
        }
    }

    private function testMissingViews()
    {
        $this->info('👀 Testing for Missing Views...');
        
        $requiredViews = [
            'dashboard.orders.index',
            'dashboard.profile.index',
            'products.show',
        ];
        
        foreach ($requiredViews as $view) {
            try {
                if (view()->exists($view)) {
                    $this->testPassed("View {$view}");
                } else {
                    $this->testFailed("View {$view}", "View file missing");
                }
            } catch (\Exception $e) {
                $this->testFailed("View {$view}", $e->getMessage());
            }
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
        $this->info('📊 Advanced Test Results Summary');
        $this->info('=================================');
        $this->info("Tests Run: {$this->testsRun}");
        $this->info("Tests Passed: {$this->testsPassed}");
        $this->info("Tests Failed: " . count($this->errors));
        $this->info("Warnings: " . count($this->warnings));
        
        if (!empty($this->errors)) {
            $this->newLine();
            $this->error('❌ ERRORS TO FIX:');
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
        
        $passRate = ($this->testsPassed / $this->testsRun) * 100;
        
        if ($passRate >= 90) {
            $this->newLine();
            $this->info("🎉 Excellent! {$passRate}% tests passed. System is in great shape.");
        } elseif ($passRate >= 75) {
            $this->newLine();
            $this->warn("⚠️  Good but needs attention. {$passRate}% tests passed.");
        } else {
            $this->newLine();
            $this->error("🚨 System needs significant fixes. Only {$passRate}% tests passed.");
        }
    }
}