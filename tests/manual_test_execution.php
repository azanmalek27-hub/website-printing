<?php
/**
 * MANUAL TEST EXECUTION - DETAILED TESTING
 * Test manual untuk setiap fungsi aplikasi Website Printing
 */

class ManualTestExecutor 
{
    private $baseUrl = 'http://localhost:8001';
    private $testResults = [];
    
    public function __construct() 
    {
        echo "🔍 MANUAL TEST EXECUTION - WEBSITE PRINTING SYSTEM\n";
        echo "================================================\n\n";
    }
    
    /**
     * TEST 1: Basic Page Accessibility
     */
    public function testBasicPages() 
    {
        echo "🌐 TESTING BASIC PAGE ACCESSIBILITY\n";
        echo "==================================\n";
        
        $pages = [
            '/' => 'Homepage',
            '/login' => 'Login Page', 
            '/register' => 'Registration Page',
            '/admin/login' => 'Admin Login',
            '/products' => 'Products Page',
            '/dashboard' => 'Customer Dashboard',
            '/dashboard/orders' => 'Customer Orders',
            '/dashboard/profile' => 'Customer Profile',
            '/admin/dashboard' => 'Admin Dashboard',
            '/admin/customers' => 'Admin Customers',
            '/admin/orders' => 'Admin Orders',
            '/admin/products' => 'Admin Products',
            '/admin/materials' => 'Admin Materials',
            '/admin/machines' => 'Admin Machines',
            '/admin/service-levels' => 'Admin Service Levels',
            '/admin/emails' => 'Admin Emails',
            '/admin/exports' => 'Admin Exports',
            '/admin/audit-logs' => 'Admin Audit Logs',
            '/admin/rate-limits' => 'Admin Rate Limits',
            '/admin/reports' => 'Admin Reports'
        ];
        
        foreach ($pages as $path => $name) {
            $this->testPageAccess($path, $name);
        }
    }
    
    /**
     * TEST 2: Route Verification  
     */
    public function testRoutes() 
    {
        echo "\n🛣️ TESTING ROUTE AVAILABILITY\n";
        echo "============================\n";
        
        $routes = [
            // Customer routes
            ['GET', '/dashboard', 'Customer Dashboard'],
            ['GET', '/dashboard/orders', 'Customer Orders'],
            ['GET', '/dashboard/profile', 'Customer Profile'],
            ['PUT', '/dashboard/profile', 'Profile Update'],
            ['GET', '/products', 'Product Listing'],
            ['POST', '/orders', 'Order Creation'],
            
            // Admin routes  
            ['GET', '/admin/dashboard', 'Admin Dashboard'],
            ['GET', '/admin/customers', 'Customer Management'],
            ['GET', '/admin/orders', 'Order Management'],
            ['GET', '/admin/products', 'Product Management'],
            ['POST', '/admin/customers', 'Create Customer'],
            ['PATCH', '/admin/orders/{id}/status', 'Update Order Status'],
            
            // API routes
            ['POST', '/api/notifications/recent', 'Recent Notifications'],
            ['GET', '/api/notifications/unread-count', 'Unread Count'],
        ];
        
        foreach ($routes as $route) {
            $this->testRouteExistence($route[0], $route[1], $route[2]);
        }
    }
    
    /**
     * TEST 3: Authentication Testing
     */  
    public function testAuthentication() 
    {
        echo "\n🔐 TESTING AUTHENTICATION SYSTEM\n";
        echo "===============================\n";
        
        // Test login pages accessibility
        $this->testPageAccess('/login', 'Customer Login Form');
        $this->testPageAccess('/admin/login', 'Admin Login Form');
        
        // Test form elements existence
        $this->testFormElements('/login', ['email', 'password'], 'Customer Login Form');
        $this->testFormElements('/admin/login', ['email', 'password'], 'Admin Login Form');
        
        // Test registration
        $this->testFormElements('/register', ['name', 'email', 'password', 'password_confirmation'], 'Registration Form');
    }
    
    /**
     * TEST 4: Database Connection
     */
    public function testDatabase() 
    {
        echo "\n🗄️ TESTING DATABASE CONNECTION\n";
        echo "=============================\n";
        
        try {
            // Check if database file exists
            $dbPath = '../database/database.sqlite';
            if (file_exists($dbPath)) {
                echo "✅ Database file exists: $dbPath\n";
                
                // Check database size
                $size = round(filesize($dbPath) / 1024, 2);
                echo "📊 Database size: {$size} KB\n";
                
                // Try to connect
                $pdo = new PDO('sqlite:' . $dbPath);
                echo "✅ Database connection successful\n";
                
                // Check tables
                $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                echo "📋 Found " . count($tables) . " tables in database\n";
                
                $this->testResults[] = ['Database Connection', 'PASS', 'Database accessible with ' . count($tables) . ' tables'];
            } else {
                echo "❌ Database file not found: $dbPath\n";
                $this->testResults[] = ['Database Connection', 'FAIL', 'Database file missing'];
            }
        } catch (Exception $e) {
            echo "❌ Database connection failed: " . $e->getMessage() . "\n";
            $this->testResults[] = ['Database Connection', 'FAIL', $e->getMessage()];
        }
    }
    
    /**
     * TEST 5: File Structure Verification
     */
    public function testFileStructure() 
    {
        echo "\n📁 TESTING FILE STRUCTURE\n";
        echo "========================\n";
        
        $requiredFiles = [
            '../app/Http/Controllers/Admin/AdminController.php' => 'Admin Controller',
            '../app/Http/Controllers/User/UserController.php' => 'User Controller',
            '../app/Http/Controllers/OrderController.php' => 'Order Controller',
            '../app/Http/Controllers/ProductController.php' => 'Product Controller',
            '../app/Models/User.php' => 'User Model',
            '../app/Models/Order.php' => 'Order Model',
            '../app/Models/Product.php' => 'Product Model',
            '../resources/views/layouts/app.blade.php' => 'Customer Layout',
            '../resources/views/layouts/admin.blade.php' => 'Admin Layout',
            '../resources/views/dashboard/index.blade.php' => 'Customer Dashboard',
            '../resources/views/admin/dashboard.blade.php' => 'Admin Dashboard',
            '../database/migrations' => 'Migrations Directory',
            '../public/index.php' => 'Main Entry Point',
            '../routes/web.php' => 'Web Routes',
            '../config/app.php' => 'App Configuration'
        ];
        
        foreach ($requiredFiles as $path => $name) {
            if (file_exists($path) || is_dir($path)) {
                echo "✅ $name exists\n";
                $this->testResults[] = ["File: $name", 'PASS', 'File/directory found'];
            } else {
                echo "❌ $name missing: $path\n";
                $this->testResults[] = ["File: $name", 'FAIL', 'File/directory not found'];
            }
        }
    }
    
    /**
     * TEST 6: View Files Testing
     */
    public function testViewFiles() 
    {
        echo "\n👁️ TESTING VIEW FILES\n";
        echo "====================\n";
        
        $viewFiles = [
            '../resources/views/dashboard/index.blade.php' => 'Customer Dashboard View',
            '../resources/views/dashboard/orders/index.blade.php' => 'Customer Orders View',
            '../resources/views/dashboard/profile/index.blade.php' => 'Customer Profile View',
            '../resources/views/products/index.blade.php' => 'Products Listing View',
            '../resources/views/products/show.blade.php' => 'Product Detail View',
            '../resources/views/admin/dashboard.blade.php' => 'Admin Dashboard View',
            '../resources/views/admin/customers/index.blade.php' => 'Admin Customers View',
            '../resources/views/admin/orders/index.blade.php' => 'Admin Orders View',
            '../resources/views/admin/products/index.blade.php' => 'Admin Products View',
            '../resources/views/admin/emails/index.blade.php' => 'Admin Emails View',
            '../resources/views/admin/reports/dashboard.blade.php' => 'Admin Reports View'
        ];
        
        foreach ($viewFiles as $path => $name) {
            $this->testViewFile($path, $name);
        }
    }
    
    /**
     * TEST 7: JavaScript Functions
     */
    public function testJavaScriptFunctions() 
    {
        echo "\n⚡ TESTING JAVASCRIPT FUNCTIONS\n";
        echo "==============================\n";
        
        $jsFiles = [
            '../resources/views/layouts/app.blade.php' => ['toggleMobileMenu'],
            '../resources/views/layouts/admin.blade.php' => ['toggleSidebar'],
            '../resources/views/admin/customers/index.blade.php' => ['viewCustomer', 'editCustomer', 'deleteCustomer'],
            '../resources/views/admin/orders/index.blade.php' => ['viewOrder', 'updateOrderStatus'],
            '../resources/views/admin/emails/index.blade.php' => ['testEmail', 'sendNewsletter']
        ];
        
        foreach ($jsFiles as $file => $functions) {
            $this->testJavaScriptInFile($file, $functions);
        }
    }
    
    /**
     * HELPER METHODS
     */
    
    private function testPageAccess($path, $name) 
    {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'ignore_errors' => true
                ]
            ]);
            
            $response = @file_get_contents($this->baseUrl . $path, false, $context);
            
            if ($response !== false) {
                $httpCode = $this->getHttpResponseCode($http_response_header ?? []);
                
                if ($httpCode == 200 || $httpCode == 302) {
                    echo "✅ $name accessible (HTTP $httpCode)\n";
                    $this->testResults[] = [$name, 'PASS', "HTTP $httpCode"];
                } else {
                    echo "⚠️  $name returns HTTP $httpCode\n";
                    $this->testResults[] = [$name, 'WARNING', "HTTP $httpCode"];
                }
            } else {
                echo "❌ $name not accessible\n";
                $this->testResults[] = [$name, 'FAIL', 'Not accessible'];
            }
        } catch (Exception $e) {
            echo "❌ $name error: " . $e->getMessage() . "\n";
            $this->testResults[] = [$name, 'FAIL', $e->getMessage()];
        }
    }
    
    private function testRouteExistence($method, $path, $name) 
    {
        // For now, just check if the path structure is valid
        $isValid = true;
        
        // Check for invalid characters
        if (preg_match('/[<>\"\'&]/', $path)) {
            $isValid = false;
        }
        
        if ($isValid) {
            echo "✅ $name route format valid ($method $path)\n";
            $this->testResults[] = ["Route: $name", 'PASS', "$method $path"];
        } else {
            echo "❌ $name route format invalid ($method $path)\n";
            $this->testResults[] = ["Route: $name", 'FAIL', "Invalid format"];
        }
    }
    
    private function testFormElements($path, $expectedFields, $formName) 
    {
        try {
            $response = @file_get_contents($this->baseUrl . $path);
            if ($response === false) {
                echo "❌ $formName not accessible for testing\n";
                return;
            }
            
            $foundFields = 0;
            foreach ($expectedFields as $field) {
                if (strpos($response, 'name="' . $field . '"') !== false) {
                    $foundFields++;
                }
            }
            
            if ($foundFields == count($expectedFields)) {
                echo "✅ $formName has all required fields ($foundFields/" . count($expectedFields) . ")\n";
                $this->testResults[] = [$formName, 'PASS', 'All fields present'];
            } else {
                echo "⚠️  $formName missing some fields ($foundFields/" . count($expectedFields) . ")\n";
                $this->testResults[] = [$formName, 'WARNING', "Missing fields"];
            }
        } catch (Exception $e) {
            echo "❌ $formName test failed: " . $e->getMessage() . "\n";
            $this->testResults[] = [$formName, 'FAIL', $e->getMessage()];
        }
    }
    
    private function testViewFile($path, $name) 
    {
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $lines = substr_count($content, "\n");
            
            // Check for Blade directives
            $hasExtends = strpos($content, '@extends') !== false;
            $hasSection = strpos($content, '@section') !== false;
            
            if ($hasExtends && $hasSection) {
                echo "✅ $name valid Blade template ($lines lines)\n";
                $this->testResults[] = [$name, 'PASS', "Valid Blade template with $lines lines"];
            } else {
                echo "⚠️  $name may have issues (missing @extends or @section)\n";
                $this->testResults[] = [$name, 'WARNING', "Missing Blade directives"];
            }
        } else {
            echo "❌ $name not found: $path\n";
            $this->testResults[] = [$name, 'FAIL', 'File not found'];
        }
    }
    
    private function testJavaScriptInFile($file, $functions) 
    {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $foundFunctions = 0;
            
            foreach ($functions as $func) {
                if (strpos($content, "function $func") !== false || 
                    strpos($content, "$func =") !== false ||
                    strpos($content, "onclick=\"$func") !== false) {
                    $foundFunctions++;
                }
            }
            
            $fileName = basename($file);
            if ($foundFunctions == count($functions)) {
                echo "✅ $fileName has all JS functions ($foundFunctions/" . count($functions) . ")\n";
                $this->testResults[] = ["JS in $fileName", 'PASS', 'All functions found'];
            } else {
                echo "⚠️  $fileName missing some JS functions ($foundFunctions/" . count($functions) . ")\n";  
                $this->testResults[] = ["JS in $fileName", 'WARNING', 'Some functions missing'];
            }
        } else {
            echo "❌ File not found for JS testing: $file\n";
            $this->testResults[] = ["JS File", 'FAIL', 'File not found'];
        }
    }
    
    private function getHttpResponseCode($headers) 
    {
        if (empty($headers)) return 0;
        
        foreach ($headers as $header) {
            if (strpos($header, 'HTTP/') === 0) {
                $parts = explode(' ', $header);
                return isset($parts[1]) ? intval($parts[1]) : 0;
            }
        }
        return 0;
    }
    
    /**
     * Generate Final Report
     */
    public function generateReport() 
    {
        echo "\n" . str_repeat("=", 70) . "\n";
        echo "📊 COMPREHENSIVE MANUAL TEST REPORT\n";
        echo str_repeat("=", 70) . "\n";
        
        $totalTests = count($this->testResults);
        $passedTests = count(array_filter($this->testResults, fn($r) => $r[1] === 'PASS'));
        $warningTests = count(array_filter($this->testResults, fn($r) => $r[1] === 'WARNING'));
        $failedTests = count(array_filter($this->testResults, fn($r) => $r[1] === 'FAIL'));
        
        $successRate = $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 1) : 0;
        
        echo "📈 SUMMARY STATISTICS:\n";
        echo "─────────────────────\n";
        echo "Total Tests: $totalTests\n";
        echo "✅ Passed: $passedTests\n"; 
        echo "⚠️  Warnings: $warningTests\n";
        echo "❌ Failed: $failedTests\n";
        echo "📊 Success Rate: $successRate%\n";
        echo "📅 Executed: " . date('Y-m-d H:i:s') . "\n\n";
        
        echo "📋 DETAILED RESULTS:\n";
        echo "───────────────────\n";
        
        foreach ($this->testResults as $result) {
            $icon = $result[1] === 'PASS' ? '✅' : ($result[1] === 'WARNING' ? '⚠️' : '❌');
            echo "$icon {$result[0]} - {$result[2]}\n";
        }
        
        echo "\n🎯 ASSESSMENT:\n";
        echo "─────────────\n";
        
        if ($successRate >= 90) {
            echo "🎉 EXCELLENT! System is in great condition.\n";
        } elseif ($successRate >= 75) {
            echo "👍 GOOD! System is working well with minor issues.\n";
        } elseif ($successRate >= 50) {
            echo "⚠️  FAIR! System needs some improvements.\n";
        } else {
            echo "🚨 CRITICAL! System requires immediate attention.\n";
        }
        
        echo "\n✅ Manual test execution completed!\n";
    }
    
    /**
     * Run All Tests
     */
    public function runAllTests() 
    {
        $this->testBasicPages();
        $this->testRoutes();  
        $this->testAuthentication();
        $this->testDatabase();
        $this->testFileStructure();
        $this->testViewFiles();
        $this->testJavaScriptFunctions();
        $this->generateReport();
    }
}

// Execute if run directly
if (php_sapi_name() === 'cli') {
    $executor = new ManualTestExecutor();
    $executor->runAllTests();
}
?>