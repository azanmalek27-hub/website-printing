<?php

/**
 * Simple Admin Access Test
 * Run this to verify admin panel access
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

echo "\n=== ADMIN ACCESS TEST ===\n";
echo "Testing admin panel accessibility...\n\n";

// Test 1: Check if admin routes are defined
echo "1. Checking admin routes...\n";
$routeOutput = shell_exec('cd "' . __DIR__ . '" && D:/xampp/php/php artisan route:list --name=admin 2>&1');
if (strpos($routeOutput, 'admin.dashboard') !== false) {
    echo "   ✓ Admin dashboard route found\n";
} else {
    echo "   ✗ Admin dashboard route NOT found\n";
}

if (strpos($routeOutput, 'admin.credits') !== false) {
    echo "   ✓ Admin credit routes found\n";
} else {
    echo "   ✗ Admin credit routes NOT found\n";
}

if (strpos($routeOutput, 'admin.orders') !== false) {
    echo "   ✓ Admin order routes found\n";
} else {
    echo "   ✗ Admin order routes NOT found\n";
}

// Test 2: Check controller files
echo "\n2. Checking admin controllers...\n";
$controllers = [
    'app/Http/Controllers/Admin/AdminController.php',
    'app/Http/Controllers/Admin/CreditManagementController.php',
    'app/Http/Controllers/Admin/OrderManagementController.php'
];

foreach ($controllers as $controller) {
    if (file_exists(__DIR__ . '/' . $controller)) {
        echo "   ✓ $controller exists\n";
        
        // Check if controller has auth middleware only (not role-based)
        $content = file_get_contents(__DIR__ . '/' . $controller);
        if (strpos($content, "middleware(['auth'])") !== false && strpos($content, 'role:admin') === false) {
            echo "     ✓ Middleware fixed (auth only)\n";
        } else {
            echo "     ✗ Middleware issue detected\n";
        }
    } else {
        echo "   ✗ $controller NOT found\n";
    }
}

// Test 3: Check view files
echo "\n3. Checking admin view files...\n";
$views = [
    'resources/views/layouts/admin.blade.php',
    'resources/views/admin/credits/index.blade.php',
    'resources/views/admin/orders/index.blade.php'
];

foreach ($views as $view) {
    if (file_exists(__DIR__ . '/' . $view)) {
        echo "   ✓ $view exists\n";
    } else {
        echo "   ✗ $view NOT found\n";
    }
}

// Test 4: Check if database is accessible
echo "\n4. Checking database connection...\n";
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    echo "   ✓ Database accessible ($userCount users found)\n";
    
    // Check if there's at least one user who can access admin
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE email LIKE '%admin%' OR name LIKE '%admin%'");
    $adminUsers = $stmt->fetchColumn();
    if ($adminUsers > 0) {
        echo "   ✓ Found $adminUsers potential admin user(s)\n";
    } else {
        echo "   ! No admin users found - you may need to create one\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
}

// Test 5: Syntax check controllers
echo "\n5. Checking PHP syntax...\n";
$syntaxResults = [];
foreach ($controllers as $controller) {
    if (file_exists(__DIR__ . '/' . $controller)) {
        $output = shell_exec('D:/xampp/php/php -l "' . __DIR__ . '/' . $controller . '" 2>&1');
        if (strpos($output, 'No syntax errors') !== false) {
            echo "   ✓ $controller syntax OK\n";
        } else {
            echo "   ✗ $controller has syntax errors\n";
            echo "     $output\n";
        }
    }
}

echo "\n=== TEST COMPLETE ===\n";
echo "\nSUGGESTED NEXT STEPS:\n";
echo "1. Make sure you're logged in to the application\n";
echo "2. Visit /admin/dashboard in your browser\n";
echo "3. If you get 'access denied', create an admin user\n";
echo "4. Admin routes now only require authentication (no special roles)\n";
echo "\nADMIN PANEL URLS:\n";
echo "- Dashboard: http://localhost:8000/admin/dashboard\n";
echo "- Credits: http://localhost:8000/admin/credits\n";
echo "- Orders: http://localhost:8000/admin/orders\n";
echo "\n";
