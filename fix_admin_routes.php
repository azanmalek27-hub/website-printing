<?php

/**
 * Fix Admin Routes Script
 * Automatically fix all admin.orders route references
 */

echo "\n=== FIXING ADMIN ROUTE REFERENCES ===\n";

$filesToFix = [
    'resources/views/layouts/admin.blade.php',
    'resources/views/admin/orders/show.blade.php',
    'resources/views/admin/orders/index.blade.php',
    'resources/views/admin/credits/user-details.blade.php',
    'resources/views/admin/artwork-files/show.blade.php'
];

foreach ($filesToFix as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        $content = file_get_contents($fullPath);
        $originalContent = $content;
        
        // Fix route('admin.orders') to route('admin.orders.index')
        $content = preg_replace(
            "/route\('admin\.orders'\)/", 
            "route('admin.orders.index')", 
            $content
        );
        
        if ($content !== $originalContent) {
            file_put_contents($fullPath, $content);
            echo "   ✓ Fixed routes in: $file\n";
        } else {
            echo "   - No changes needed in: $file\n";
        }
    } else {
        echo "   ! File not found: $file\n";
    }
}

echo "\n=== ROUTE FIXING COMPLETE ===\n";
echo "\nTesting routes...\n";

// Test if routes work now
$output = shell_exec('cd "' . __DIR__ . '" && D:/xampp/php/php artisan route:list --name=admin.orders.index 2>&1');
if (strpos($output, 'admin.orders.index') !== false) {
    echo "✓ admin.orders.index route exists\n";
} else {
    echo "✗ admin.orders.index route issue\n";
}

echo "\n✓ ADMIN ROUTES SHOULD NOW WORK! ✓\n";
echo "\nTo test:\n";
echo "1. Start server: php artisan serve\n";
echo "2. Login as admin: admin@printing.com / admin123\n";
echo "3. Visit: http://localhost:8000/admin/orders\n";
echo "\n";
