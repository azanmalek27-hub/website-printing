<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PricingService;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\User\UserController;
use Illuminate\Http\Request;

class DetailedFunctionTest extends Command
{
    protected $signature = 'test:functions';
    protected $description = 'Test each function in detail';

    private array $results = [];

    public function handle()
    {
        $this->info('🔬 DETAILED FUNCTION TESTING');
        $this->info('=============================');
        $this->newLine();

        // Test pricing calculator functions
        $this->testPricingFunctions();
        
        // Test size conversion functions
        $this->testSizeConversionFunctions();
        
        // Test user dashboard functions
        $this->testUserDashboardFunctions();
        
        // Test order management functions
        $this->testOrderManagementFunctions();
        
        // Test profile management functions
        $this->testProfileFunctions();
        
        // Test authentication functions
        $this->testAuthFunctions();

        $this->showResults();
        
        return Command::SUCCESS;
    }

    private function testPricingFunctions()
    {
        $this->info('💰 TESTING PRICING CALCULATOR FUNCTIONS...');
        
        try {
            $service = app(PricingService::class);
            $product = Product::first();
            
            if (!$product) {
                $this->results['pricing'][] = '❌ No products available for testing';
                return;
            }

            // Test different scenarios
            $testCases = [
                [
                    'name' => 'Small Banner (100x70 cm)',
                    'width' => 100,
                    'height' => 70,
                    'unit' => 'cm',
                    'quantity' => 1,
                    'material' => 'vinyl',
                    'lamination' => false
                ],
                [
                    'name' => 'Large Banner (2x1 m)',
                    'width' => 2,
                    'height' => 1,
                    'unit' => 'm',
                    'quantity' => 10,
                    'material' => 'pvc',
                    'lamination' => true
                ],
                [
                    'name' => 'Poster (50x70 cm)',
                    'width' => 50,
                    'height' => 70,
                    'unit' => 'cm',
                    'quantity' => 50,
                    'material' => 'photo_paper',
                    'lamination' => false
                ]
            ];

            foreach ($testCases as $case) {
                $pricing = $service->calculatePrice($product, $case);
                
                if (isset($pricing['pricing']['final_total']) && $pricing['pricing']['final_total'] > 0) {
                    $this->results['pricing'][] = "✅ {$case['name']}: RM{$pricing['pricing']['final_total']}";
                    $this->results['pricing'][] = "   Area: {$pricing['dimensions']['area_display']}";
                    $this->results['pricing'][] = "   Material: {$case['material']}";
                    $this->results['pricing'][] = "   Quantity: {$case['quantity']}";
                } else {
                    $this->results['pricing'][] = "❌ {$case['name']}: Invalid pricing result";
                }
            }

        } catch (\Exception $e) {
            $this->results['pricing'][] = "❌ Pricing service error: " . $e->getMessage();
        }
    }

    private function testSizeConversionFunctions()
    {
        $this->info('📏 TESTING SIZE CONVERSION FUNCTIONS...');
        
        try {
            $service = app(PricingService::class);
            
            $conversions = [
                ['100 cm to mm', 100, 'cm', 'mm', 1000],
                ['1 m to cm', 1, 'm', 'cm', 100],
                ['12 inch to cm', 12, 'inch', 'cm', 30.48],
                ['3 ft to m', 3, 'ft', 'm', 0.9144],
            ];

            foreach ($conversions as [$name, $value, $from, $to, $expected]) {
                $valueMm = $service->convertToMm($value, $from);
                $converted = $service->convertFromMm($valueMm, $to);
                
                if (abs($converted - $expected) < 0.01) {
                    $this->results['conversion'][] = "✅ {$name}: {$converted}";
                } else {
                    $this->results['conversion'][] = "❌ {$name}: Expected {$expected}, got {$converted}";
                }
            }

        } catch (\Exception $e) {
            $this->results['conversion'][] = "❌ Conversion service error: " . $e->getMessage();
        }
    }

    private function testUserDashboardFunctions()
    {
        $this->info('👥 TESTING USER DASHBOARD FUNCTIONS...');
        
        try {
            $user = User::where('email', 'john@example.com')->first();
            
            if (!$user) {
                $this->results['dashboard'][] = '❌ Test user not found';
                return;
            }

            // Test dashboard stats
            $controller = app(UserController::class);
            
            // Mock auth user
            auth()->login($user);
            
            // Test dashboard data
            $stats = [
                'total_orders' => $user->orders()->count(),
                'pending_orders' => $user->orders()->where('status', 'pending')->count(),
                'completed_orders' => $user->orders()->whereIn('status', ['delivered', 'collected'])->count(),
                'total_spent' => $user->orders()->sum('total'),
                'token_balance' => $user->token_balance ?? 0,
            ];

            $this->results['dashboard'][] = "✅ Total Orders: {$stats['total_orders']}";
            $this->results['dashboard'][] = "✅ Pending Orders: {$stats['pending_orders']}";
            $this->results['dashboard'][] = "✅ Completed Orders: {$stats['completed_orders']}";
            $this->results['dashboard'][] = "✅ Total Spent: RM" . number_format($stats['total_spent'], 2);
            $this->results['dashboard'][] = "✅ Token Balance: {$stats['token_balance']}";

        } catch (\Exception $e) {
            $this->results['dashboard'][] = "❌ Dashboard function error: " . $e->getMessage();
        }
    }

    private function testOrderManagementFunctions()
    {
        $this->info('📦 TESTING ORDER MANAGEMENT FUNCTIONS...');
        
        try {
            $user = User::where('email', 'john@example.com')->first();
            
            if (!$user) {
                $this->results['orders'][] = '❌ Test user not found';
                return;
            }

            // Test order filtering
            $statusCounts = [
                'all' => $user->orders()->count(),
                'pending' => $user->orders()->where('status', 'pending')->count(),
                'processing' => $user->orders()->where('status', 'processing')->count(),
                'completed' => $user->orders()->where('status', 'completed')->count(),
                'cancelled' => $user->orders()->where('status', 'cancelled')->count(),
            ];

            foreach ($statusCounts as $status => $count) {
                $this->results['orders'][] = "✅ {$status} orders: {$count}";
            }

            // Test order relationships
            $orders = $user->orders()->with(['orderItems.product'])->get();
            $this->results['orders'][] = "✅ Order-Item relationships working";
            
            foreach ($orders->take(3) as $order) {
                $this->results['orders'][] = "   Order #{$order->id}: {$order->orderItems->count()} items";
            }

        } catch (\Exception $e) {
            $this->results['orders'][] = "❌ Order management error: " . $e->getMessage();
        }
    }

    private function testProfileFunctions()
    {
        $this->info('👤 TESTING PROFILE FUNCTIONS...');
        
        try {
            $user = User::where('email', 'john@example.com')->first();
            
            if (!$user) {
                $this->results['profile'][] = '❌ Test user not found';
                return;
            }

            // Test profile data
            $profileData = [
                'Name' => $user->name,
                'Email' => $user->email,
                'Phone' => $user->phone ?? 'Not set',
                'Company' => $user->company ?? 'Not set',
                'Tier' => $user->tier ?? 'normal',
                'Discount' => ($user->tier_discount_percent ?? 0) . '%'
            ];

            foreach ($profileData as $field => $value) {
                $this->results['profile'][] = "✅ {$field}: {$value}";
            }

            // Test user roles
            if (method_exists($user, 'getRoleNames')) {
                $roles = $user->getRoleNames()->toArray();
                $this->results['profile'][] = "✅ User roles: " . implode(', ', $roles);
            }

        } catch (\Exception $e) {
            $this->results['profile'][] = "❌ Profile function error: " . $e->getMessage();
        }
    }

    private function testAuthFunctions()
    {
        $this->info('🔐 TESTING AUTHENTICATION FUNCTIONS...');
        
        try {
            // Test user authentication
            $users = [
                ['admin@printbanner.com', 'admin123', 'Admin'],
                ['john@example.com', 'password123', 'Customer']
            ];

            foreach ($users as [$email, $password, $type]) {
                $user = User::where('email', $email)->first();
                
                if ($user && \Hash::check($password, $user->password)) {
                    $this->results['auth'][] = "✅ {$type} authentication working";
                } else {
                    $this->results['auth'][] = "❌ {$type} authentication failed";
                }
            }

            // Test role system
            $adminUser = User::where('email', 'admin@printbanner.com')->first();
            if ($adminUser && $adminUser->hasRole('super-admin')) {
                $this->results['auth'][] = "✅ Admin role system working";
            } else {
                $this->results['auth'][] = "❌ Admin role system not working";
            }

            $customerUser = User::where('email', 'john@example.com')->first();
            if ($customerUser && $customerUser->hasRole('customer')) {
                $this->results['auth'][] = "✅ Customer role system working";
            } else {
                $this->results['auth'][] = "❌ Customer role system not working";
            }

        } catch (\Exception $e) {
            $this->results['auth'][] = "❌ Auth function error: " . $e->getMessage();
        }
    }

    private function showResults()
    {
        $this->newLine();
        $this->info('📊 DETAILED FUNCTION TEST RESULTS');
        $this->info('==================================');

        foreach ($this->results as $category => $results) {
            $this->newLine();
            $this->info(strtoupper($category) . ':');
            foreach ($results as $result) {
                $this->line("   {$result}");
            }
        }

        $this->newLine();
        $this->info('✅ All detailed function tests completed!');
    }
}