<?php

/**
 * Create Admin User Script
 * Run this to create an admin user for accessing the admin panel
 */

require_once __DIR__ . '/vendor/autoload.php';

// Check if we're in CLI mode
if (php_sapi_name() !== 'cli') {
    die("This script must be run from command line.\n");
}

echo "\n=== CREATE ADMIN USER ===\n";

try {
    // Connect to database
    $pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['admin@printing.com']);
    $adminExists = $stmt->fetchColumn();
    
    if ($adminExists > 0) {
        echo "Admin user already exists with email: admin@printing.com\n";
        echo "You can login with this account to access the admin panel.\n\n";
        
        // Update password for existing admin
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, credit_balance = 1000 WHERE email = ?");
        $stmt->execute([$hashedPassword, 'admin@printing.com']);
        echo "Password updated to: admin123\n";
        echo "Credit balance set to: RM 1000.00\n";
    } else {
        // Create new admin user
        $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, credit_balance, email_verified_at, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            'Administrator',
            'admin@printing.com',
            $hashedPassword,
            1000.00, // Starting credit balance
            $now,    // Email verified
            $now,
            $now
        ]);
        
        echo "\u2713 Admin user created successfully!\n\n";
        echo "Login Details:\n";
        echo "Email: admin@printing.com\n";
        echo "Password: admin123\n";
        echo "Credit Balance: RM 1000.00\n\n";
    }
    
    // Also create a test customer if needed
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute(['customer@printing.com']);
    $customerExists = $stmt->fetchColumn();
    
    if ($customerExists === 0) {
        $hashedPassword = password_hash('customer123', PASSWORD_BCRYPT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, credit_balance, email_verified_at, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            'Test Customer',
            'customer@printing.com',
            $hashedPassword,
            500.00, // Starting credit balance
            $now,   // Email verified
            $now,
            $now
        ]);
        
        echo "\u2713 Test customer created successfully!\n\n";
        echo "Customer Login Details:\n";
        echo "Email: customer@printing.com\n";
        echo "Password: customer123\n";
        echo "Credit Balance: RM 500.00\n\n";
    }
    
    // Show current user stats
    $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];
    
    $stmt = $pdo->query("SELECT SUM(credit_balance) as total_credits FROM users");
    $totalCredits = $stmt->fetch(PDO::FETCH_ASSOC)['total_credits'];
    
    echo "=== SYSTEM SUMMARY ===\n";
    echo "Total Users: $totalUsers\n";
    echo "Total Credits: RM " . number_format($totalCredits, 2) . "\n\n";
    
    echo "=== ADMIN PANEL ACCESS ===\n";
    echo "1. Start your Laravel application (php artisan serve)\n";
    echo "2. Login with admin credentials above\n";
    echo "3. Visit these admin URLs:\n";
    echo "   - Dashboard: http://localhost:8000/admin/dashboard\n";
    echo "   - Credits: http://localhost:8000/admin/credits\n";
    echo "   - Orders: http://localhost:8000/admin/orders\n\n";
    
    echo "=== CUSTOMER PANEL ACCESS ===\n";
    echo "1. Login with customer credentials above\n";
    echo "2. Visit these customer URLs:\n";
    echo "   - Dashboard: http://localhost:8000/customer/dashboard\n";
    echo "   - Orders: http://localhost:8000/customer/orders\n";
    echo "   - Credits: http://localhost:8000/customer/credit-history\n";
    echo "   - Profile: http://localhost:8000/customer/profile\n\n";
    
    echo "\u2713 ADMIN PANEL IS NOW READY! \u2713\n\n";
    
} catch (Exception $e) {
    echo "\u2717 Error: " . $e->getMessage() . "\n";
    exit(1);
}
