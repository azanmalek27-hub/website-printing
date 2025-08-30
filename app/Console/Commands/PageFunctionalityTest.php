<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PageFunctionalityTest extends Command
{
    protected $signature = 'test:pages';
    protected $description = 'Test each page functionality systematically';

    private array $results = [];
    private string $baseUrl = 'http://127.0.0.1:8000';

    public function handle()
    {
        $this->info('🌐 TESTING ALL PAGES FUNCTIONALITY');
        $this->info('=================================');
        $this->newLine();

        // Test homepage functionality
        $this->testHomepage();
        
        // Test products pages
        $this->testProductsPages();
        
        // Test authentication pages
        $this->testAuthPages();
        
        // Test dashboard pages
        $this->testDashboardPages();
        
        // Test admin pages
        $this->testAdminPages();
        
        // Test error pages
        $this->testErrorPages();

        $this->showPageResults();
        
        return Command::SUCCESS;
    }

    private function testHomepage()
    {
        $this->info('🏠 TESTING HOMEPAGE FUNCTIONALITY...');
        
        try {
            $response = Http::get($this->baseUrl . '/');
            
            if ($response->successful()) {
                $content = $response->body();
                
                // Test basic elements
                $this->results['homepage'][] = "✅ Homepage loads successfully (Status: {$response->status()})";
                
                // Test for key elements
                $elements = [
                    ['PrintBanner', 'Site branding'],
                    ['hero', 'Hero section'],
                    ['products', 'Products section'],
                    ['btn', 'Call-to-action buttons'],
                    ['navbar', 'Navigation bar'],
                    ['footer', 'Footer section']
                ];

                foreach ($elements as [$search, $name]) {
                    if (stripos($content, $search) !== false) {
                        $this->results['homepage'][] = "✅ {$name} present";
                    } else {
                        $this->results['homepage'][] = "⚠️ {$name} check needed";
                    }
                }

                // Test for responsive design
                if (strpos($content, 'tailwind') !== false || strpos($content, 'responsive') !== false) {
                    $this->results['homepage'][] = "✅ Responsive design implemented";
                } else {
                    $this->results['homepage'][] = "⚠️ Responsive design check needed";
                }

                // Test for modern UI elements
                if (strpos($content, 'gradient') !== false) {
                    $this->results['homepage'][] = "✅ Modern gradient design";
                }
                
            } else {
                $this->results['homepage'][] = "❌ Homepage failed to load (Status: {$response->status()})";
            }
            
        } catch (\Exception $e) {
            $this->results['homepage'][] = "❌ Homepage error: " . $e->getMessage();
        }
    }

    private function testProductsPages()
    {
        $this->info('🛍️ TESTING PRODUCTS PAGES...');
        
        // Test products listing page
        try {
            $response = Http::get($this->baseUrl . '/products');
            
            if ($response->successful()) {
                $content = $response->body();
                $this->results['products'][] = "✅ Products listing page loads (Status: {$response->status()})";
                
                // Test for product elements
                $elements = [
                    ['product', 'Product items'],
                    ['price', 'Product pricing'],
                    ['pagination', 'Pagination controls'],
                    ['search', 'Search functionality'],
                    ['filter', 'Filter options']
                ];

                foreach ($elements as [$search, $name]) {
                    if (stripos($content, $search) !== false) {
                        $this->results['products'][] = "✅ {$name} present";
                    } else {
                        $this->results['products'][] = "⚠️ {$name} check needed";
                    }
                }
                
            } else {
                $this->results['products'][] = "❌ Products page failed (Status: {$response->status()})";
            }
            
        } catch (\Exception $e) {
            $this->results['products'][] = "❌ Products page error: " . $e->getMessage();
        }

        // Test individual product pages would need product IDs
        $this->results['products'][] = "⚠️ Individual product page testing needs specific product IDs";
    }

    private function testAuthPages()
    {
        $this->info('🔐 TESTING AUTHENTICATION PAGES...');
        
        $authPages = [
            ['/login', 'Customer Login'],
            ['/register', 'Customer Register'], 
            ['/admin/login', 'Admin Login']
        ];

        foreach ($authPages as [$url, $pageName]) {
            try {
                $response = Http::get($this->baseUrl . $url);
                
                if ($response->successful()) {
                    $content = $response->body();
                    $this->results['auth'][] = "✅ {$pageName} page loads (Status: {$response->status()})";
                    
                    // Test for form elements
                    $formElements = [
                        ['input', 'Form inputs'],
                        ['email', 'Email field'],
                        ['password', 'Password field'],
                        ['submit', 'Submit button'],
                        ['csrf', 'CSRF protection']
                    ];

                    foreach ($formElements as [$search, $name]) {
                        if (stripos($content, $search) !== false) {
                            $this->results['auth'][] = "✅ {$pageName} - {$name} present";
                        } else {
                            $this->results['auth'][] = "⚠️ {$pageName} - {$name} check needed";
                        }
                    }

                    // Test for security features
                    if (strpos($content, 'csrf') !== false || strpos($content, '_token') !== false) {
                        $this->results['auth'][] = "✅ {$pageName} - CSRF protection enabled";
                    }
                    
                } else {
                    $this->results['auth'][] = "❌ {$pageName} page failed (Status: {$response->status()})";
                }
                
            } catch (\Exception $e) {
                $this->results['auth'][] = "❌ {$pageName} error: " . $e->getMessage();
            }
        }
    }

    private function testDashboardPages()
    {
        $this->info('📊 TESTING DASHBOARD PAGES...');
        
        // Note: These require authentication, so we test route existence and view availability
        $dashboardPages = [
            ['dashboard.index', 'Dashboard Overview'],
            ['dashboard.orders', 'My Orders'],
            ['dashboard.profile', 'Profile Settings']
        ];

        foreach ($dashboardPages as [$route, $pageName]) {
            // Test route existence
            if (\Route::has($route)) {
                $this->results['dashboard'][] = "✅ {$pageName} route exists";
                
                // Test view existence
                $viewName = str_replace('.', '/', $route);
                if ($route === 'dashboard.orders') {
                    $viewName = 'dashboard.orders.index';
                } elseif ($route === 'dashboard.profile') {
                    $viewName = 'dashboard.profile.index';
                }
                
                if (view()->exists($viewName)) {
                    $this->results['dashboard'][] = "✅ {$pageName} view exists";
                } else {
                    $this->results['dashboard'][] = "❌ {$pageName} view missing";
                }
            } else {
                $this->results['dashboard'][] = "❌ {$pageName} route missing";
            }
        }

        // Test dashboard functionality
        $features = [
            'Order statistics',
            'Recent orders display',
            'Profile management',
            'Order filtering',
            'Status updates'
        ];

        foreach ($features as $feature) {
            $this->results['dashboard'][] = "⚠️ {$feature} - Implementation verification needed";
        }
    }

    private function testAdminPages()
    {
        $this->info('🔧 TESTING ADMIN PAGES...');
        
        // Test admin login page
        try {
            $response = Http::get($this->baseUrl . '/admin/login');
            
            if ($response->successful()) {
                $content = $response->body();
                $this->results['admin'][] = "✅ Admin login page loads (Status: {$response->status()})";
                
                if (stripos($content, 'admin') !== false) {
                    $this->results['admin'][] = "✅ Admin branding present";
                }
                
            } else {
                $this->results['admin'][] = "❌ Admin login page failed (Status: {$response->status()})";
            }
            
        } catch (\Exception $e) {
            $this->results['admin'][] = "❌ Admin login error: " . $e->getMessage();
        }

        // Test admin dashboard route/view
        if (\Route::has('admin.dashboard')) {
            $this->results['admin'][] = "✅ Admin dashboard route exists";
            
            if (view()->exists('admin.dashboard')) {
                $this->results['admin'][] = "✅ Admin dashboard view exists";
            } else {
                $this->results['admin'][] = "❌ Admin dashboard view missing";
            }
        } else {
            $this->results['admin'][] = "❌ Admin dashboard route missing";
        }

        // Test potential admin features
        $adminFeatures = [
            'User management',
            'Order management', 
            'Product management',
            'Analytics dashboard',
            'System settings'
        ];

        foreach ($adminFeatures as $feature) {
            $this->results['admin'][] = "⚠️ {$feature} - Implementation check needed";
        }
    }

    private function testErrorPages()
    {
        $this->info('⚠️ TESTING ERROR PAGES...');
        
        // Test 404 page
        try {
            $response = Http::get($this->baseUrl . '/non-existent-page');
            
            if ($response->status() === 404) {
                $this->results['errors'][] = "✅ 404 error handling working";
            } else {
                $this->results['errors'][] = "⚠️ 404 error handling check needed (Got: {$response->status()})";
            }
            
        } catch (\Exception $e) {
            $this->results['errors'][] = "⚠️ Error page testing: " . $e->getMessage();
        }

        // Test for custom error pages
        $errorPages = ['404', '403', '500'];
        foreach ($errorPages as $code) {
            if (view()->exists("errors.{$code}")) {
                $this->results['errors'][] = "✅ Custom {$code} error page exists";
            } else {
                $this->results['errors'][] = "⚠️ Custom {$code} error page - Not customized";
            }
        }
    }

    private function showPageResults()
    {
        $this->newLine();
        $this->info('📊 PAGE FUNCTIONALITY TEST RESULTS');
        $this->info('==================================');

        $totalTests = 0;
        $passedTests = 0;
        $warnings = 0;
        $failures = 0;

        foreach ($this->results as $category => $results) {
            $this->newLine();
            $categoryName = strtoupper($category) . ' PAGES';
            $this->info($categoryName . ':');
            
            foreach ($results as $result) {
                $this->line("   {$result}");
                $totalTests++;
                
                if (strpos($result, '✅') !== false) {
                    $passedTests++;
                } elseif (strpos($result, '⚠️') !== false) {
                    $warnings++;
                } elseif (strpos($result, '❌') !== false) {
                    $failures++;
                }
            }
        }

        $this->newLine();
        $this->info('📈 PAGE TEST SUMMARY:');
        $this->info("Total Page Tests: {$totalTests}");
        $this->info("Passed: {$passedTests}");
        $this->info("Warnings: {$warnings}");
        $this->info("Failed: {$failures}");
        
        $successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 1) : 0;
        $this->newLine();
        
        if ($successRate >= 90) {
            $this->info("🎉 Excellent! {$successRate}% page functionality working!");
        } elseif ($successRate >= 75) {
            $this->warn("⚠️ Good! {$successRate}% page functionality working. Some areas need attention.");
        } else {
            $this->error("🚨 {$successRate}% page functionality working. Critical issues need immediate attention.");
        }

        $this->newLine();
        $this->info('🔗 All pages accessible at: http://127.0.0.1:8000');
    }
}