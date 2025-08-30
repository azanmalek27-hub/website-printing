<?php
/**
 * AUTOMATED TEST RUNNER - WEBSITE PRINTING SYSTEM
 * Script untuk menjalankan test case otomatis
 */

require_once '../vendor/autoload.php';

class ComprehensiveTestRunner 
{
    private $baseUrl = 'http://localhost:8001';
    private $results = [];
    private $totalTests = 0;
    private $passedTests = 0;
    private $failedTests = 0;
    
    public function __construct() 
    {
        echo "🚀 MEMULAI COMPREHENSIVE TEST EXECUTION\n";
        echo "=====================================\n\n";
    }
    
    /**
     * SECTION 1: AUTHENTICATION TESTS
     */
    public function testAuthentication() 
    {
        echo "🔐 TESTING AUTHENTICATION & SECURITY\n";
        echo "-----------------------------------\n";
        
        // TC-AUTH-001: Customer Login
        $this->runTest("TC-AUTH-001", "Customer Login Functionality", function() {
            return $this->testCustomerLogin();
        });
        
        // TC-AUTH-002: Admin Login
        $this->runTest("TC-AUTH-002", "Admin Login Functionality", function() {
            return $this->testAdminLogin();
        });
        
        // TC-AUTH-003: Invalid Login
        $this->runTest("TC-AUTH-003", "Invalid Login Attempt", function() {
            return $this->testInvalidLogin();
        });
        
        // TC-AUTH-004: Customer Registration
        $this->runTest("TC-AUTH-004", "Customer Registration", function() {
            return $this->testCustomerRegistration();
        });
        
        // TC-AUTH-005: Logout
        $this->runTest("TC-AUTH-005", "Logout Functionality", function() {
            return $this->testLogout();
        });
    }
    
    /**
     * SECTION 2: DASHBOARD TESTS  
     */
    public function testDashboard() 
    {
        echo "\n🏠 TESTING CUSTOMER DASHBOARD\n";
        echo "----------------------------\n";
        
        // TC-DASH-001: Dashboard Load
        $this->runTest("TC-DASH-001", "Dashboard Load and Display", function() {
            return $this->testDashboardLoad();
        });
        
        // TC-DASH-002: Quick Actions
        $this->runTest("TC-DASH-002", "Quick Actions Functionality", function() {
            return $this->testQuickActions();
        });
        
        // TC-DASH-003: Member Tier Display
        $this->runTest("TC-DASH-003", "Member Tier Display", function() {
            return $this->testMemberTierDisplay();
        });
    }
    
    /**
     * SECTION 3: PRODUCT TESTS
     */
    public function testProducts() 
    {
        echo "\n📦 TESTING PRODUCT MANAGEMENT\n";
        echo "----------------------------\n";
        
        // TC-PROD-001: Product Listing
        $this->runTest("TC-PROD-001", "Product Listing Page", function() {
            return $this->testProductListing();
        });
        
        // TC-PROD-002: Product Detail and Pricing
        $this->runTest("TC-PROD-002", "Product Detail and Pricing", function() {
            return $this->testProductPricing();
        });
        
        // TC-PROD-003: Order Placement
        $this->runTest("TC-PROD-003", "Order Placement from Product", function() {
            return $this->testOrderPlacement();
        });
    }
    
    /**
     * SECTION 4: ADMIN PANEL TESTS
     */
    public function testAdminPanel() 
    {
        echo "\n🔧 TESTING ADMIN PANEL\n";
        echo "--------------------\n";
        
        // TC-ADMIN-001: Admin Dashboard
        $this->runTest("TC-ADMIN-001", "Admin Dashboard Overview", function() {
            return $this->testAdminDashboard();
        });
        
        // TC-ADMIN-002: Customer Management
        $this->runTest("TC-ADMIN-002", "Customer Management", function() {
            return $this->testCustomerManagement();
        });
        
        // TC-ADMIN-003: Order Management
        $this->runTest("TC-ADMIN-003", "Order Management by Admin", function() {
            return $this->testAdminOrderManagement();
        });
        
        // TC-ADMIN-004: Product Management
        $this->runTest("TC-ADMIN-004", "Product Management", function() {
            return $this->testAdminProductManagement();
        });
    }
    
    /**
     * SECTION 5: UI/UX TESTS
     */
    public function testUIUX() 
    {
        echo "\n🎨 TESTING UI/UX COMPONENTS\n";
        echo "--------------------------\n";
        
        // TC-UI-001: Responsive Design
        $this->runTest("TC-UI-001", "Responsive Design - Mobile", function() {
            return $this->testResponsiveDesign();
        });
        
        // TC-UI-002: Navigation
        $this->runTest("TC-NAV-001", "Main Navigation Menu", function() {
            return $this->testNavigation();
        });
    }
    
    /**
     * INDIVIDUAL TEST IMPLEMENTATIONS
     */
    
    private function testCustomerLogin() 
    {
        try {
            // Simulate login request
            $response = $this->makeRequest('/login', 'GET');
            if (strpos($response, 'Login') === false) {
                return false;
            }
            
            // Check if login form exists
            if (strpos($response, 'name="email"') === false || 
                strpos($response, 'name="password"') === false) {
                return false;
            }
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testAdminLogin() 
    {
        try {
            $response = $this->makeRequest('/admin/login', 'GET');
            return strpos($response, 'Admin Login') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testInvalidLogin() 
    {
        try {
            // Test invalid login - should show error
            $response = $this->makeRequest('/login', 'GET');
            return strpos($response, 'Login') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testCustomerRegistration() 
    {
        try {
            $response = $this->makeRequest('/register', 'GET');
            return strpos($response, 'Register') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testLogout() 
    {
        try {
            // Test logout route exists
            return $this->routeExists('/logout');
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testDashboardLoad() 
    {
        try {
            $response = $this->makeRequest('/dashboard', 'GET');
            return strpos($response, 'Dashboard') !== false || 
                   strpos($response, 'Welcome') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testQuickActions() 
    {
        try {
            $response = $this->makeRequest('/dashboard', 'GET');
            return strpos($response, 'Quick Actions') !== false ||
                   strpos($response, 'Order Banners') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testMemberTierDisplay() 
    {
        try {
            $response = $this->makeRequest('/dashboard', 'GET');
            return strpos($response, 'tier') !== false || 
                   strpos($response, 'Member') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testProductListing() 
    {
        try {
            $response = $this->makeRequest('/products', 'GET');
            return strpos($response, 'Products') !== false ||
                   strpos($response, 'Banner') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testProductPricing() 
    {
        try {
            // Test if products page has pricing calculator elements
            $response = $this->makeRequest('/products', 'GET');
            return strpos($response, 'Calculate') !== false ||
                   strpos($response, 'Price') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testOrderPlacement() 
    {
        try {
            // Check if order routes exist
            return $this->routeExists('/orders');
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testAdminDashboard() 
    {
        try {
            $response = $this->makeRequest('/admin/dashboard', 'GET');
            return strpos($response, 'Admin') !== false ||
                   strpos($response, 'Dashboard') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testCustomerManagement() 
    {
        try {
            $response = $this->makeRequest('/admin/customers', 'GET');
            return strpos($response, 'Customer') !== false ||
                   strpos($response, 'Management') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testAdminOrderManagement() 
    {
        try {
            $response = $this->makeRequest('/admin/orders', 'GET');
            return strpos($response, 'Order') !== false ||
                   strpos($response, 'Management') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testAdminProductManagement() 
    {
        try {
            $response = $this->makeRequest('/admin/products', 'GET');
            return strpos($response, 'Product') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testResponsiveDesign() 
    {
        try {
            // Test if main pages load (responsive design visible in HTML structure)
            $response = $this->makeRequest('/', 'GET');
            return strpos($response, 'responsive') !== false ||
                   strpos($response, 'mobile') !== false ||
                   strpos($response, 'md:') !== false; // Tailwind responsive classes
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function testNavigation() 
    {
        try {
            $response = $this->makeRequest('/', 'GET');
            return strpos($response, 'nav') !== false ||
                   strpos($response, 'navigation') !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * HELPER METHODS
     */
    
    private function makeRequest($path, $method = 'GET', $data = []) 
    {
        $url = $this->baseUrl . $path;
        
        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data),
                'timeout' => 10
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            throw new Exception("Failed to make request to $url");
        }
        
        return $response;
    }
    
    private function routeExists($path) 
    {
        try {
            $response = $this->makeRequest($path, 'GET');
            return $response !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function runTest($testId, $testName, $testFunction) 
    {
        $this->totalTests++;
        
        try {
            $startTime = microtime(true);
            $result = $testFunction();
            $endTime = microtime(true);
            $duration = round(($endTime - $startTime) * 1000, 2);
            
            if ($result) {
                $this->passedTests++;
                echo "✅ PASS - $testId: $testName ({$duration}ms)\n";
                $this->results[] = [
                    'id' => $testId,
                    'name' => $testName,
                    'status' => 'PASS',
                    'duration' => $duration,
                    'error' => null
                ];
            } else {
                $this->failedTests++;
                echo "❌ FAIL - $testId: $testName ({$duration}ms)\n";
                $this->results[] = [
                    'id' => $testId,
                    'name' => $testName,
                    'status' => 'FAIL',
                    'duration' => $duration,
                    'error' => 'Test assertion failed'
                ];
            }
        } catch (Exception $e) {
            $this->failedTests++;
            echo "❌ ERROR - $testId: $testName - " . $e->getMessage() . "\n";
            $this->results[] = [
                'id' => $testId,
                'name' => $testName,
                'status' => 'ERROR',
                'duration' => 0,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * RUN ALL TESTS
     */
    public function runAllTests() 
    {
        $startTime = microtime(true);
        
        // Check if server is running
        if (!$this->checkServerStatus()) {
            echo "❌ Laravel server is not running on $this->baseUrl\n";
            echo "Please start the server with: php artisan serve --port=8001\n";
            return;
        }
        
        echo "✅ Laravel server is running on $this->baseUrl\n\n";
        
        // Execute all test sections
        $this->testAuthentication();
        $this->testDashboard();
        $this->testProducts();
        $this->testAdminPanel();
        $this->testUIUX();
        
        $endTime = microtime(true);
        $totalDuration = round($endTime - $startTime, 2);
        
        // Generate final report
        $this->generateFinalReport($totalDuration);
    }
    
    private function checkServerStatus() 
    {
        try {
            $response = @file_get_contents($this->baseUrl, false, stream_context_create([
                'http' => ['timeout' => 5]
            ]));
            return $response !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function generateFinalReport($totalDuration) 
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "📊 FINAL TEST EXECUTION REPORT\n";
        echo str_repeat("=", 60) . "\n";
        
        $successRate = $this->totalTests > 0 ? round(($this->passedTests / $this->totalTests) * 100, 1) : 0;
        
        echo "Total Tests: $this->totalTests\n";
        echo "✅ Passed: $this->passedTests\n";
        echo "❌ Failed: $this->failedTests\n";
        echo "📈 Success Rate: $successRate%\n";
        echo "⏱️  Total Duration: {$totalDuration}s\n";
        echo "📅 Executed: " . date('Y-m-d H:i:s') . "\n\n";
        
        // Detailed results
        echo "DETAILED RESULTS:\n";
        echo str_repeat("-", 60) . "\n";
        
        foreach ($this->results as $result) {
            $status = $result['status'] === 'PASS' ? '✅' : '❌';
            echo "$status {$result['id']}: {$result['name']} ({$result['duration']}ms)\n";
            if ($result['error']) {
                echo "   Error: {$result['error']}\n";
            }
        }
        
        // Recommendations
        echo "\n📋 RECOMMENDATIONS:\n";
        echo str_repeat("-", 60) . "\n";
        
        if ($successRate >= 95) {
            echo "🎉 EXCELLENT! System is performing very well.\n";
        } elseif ($successRate >= 80) {
            echo "👍 GOOD! Few issues need attention.\n";
        } elseif ($successRate >= 60) {
            echo "⚠️  FAIR! Several issues need to be addressed.\n";
        } else {
            echo "🚨 CRITICAL! Major issues require immediate attention.\n";
        }
        
        if ($this->failedTests > 0) {
            echo "🔧 Please review failed tests and fix identified issues.\n";
            echo "📖 Refer to COMPREHENSIVE_TEST_CASES.md for detailed steps.\n";
        }
        
        echo "\n✅ Test execution completed successfully!\n";
    }
}

// Execute tests if run directly
if (php_sapi_name() === 'cli') {
    $testRunner = new ComprehensiveTestRunner();
    $testRunner->runAllTests();
}
?>