<?php
/**
 * Create Test Admin User for Media Library Testing
 */

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use App\Models\User;
use Spatie\Permission\Models\Role;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "🔧 CREATING TEST ADMIN USER\n";
echo "============================\n\n";

try {
    // Create roles if they don't exist
    $roles = ['super-admin', 'admin', 'marketing', 'designer', 'auditor', 'customer'];
    
    foreach ($roles as $roleName) {
        $role = Role::firstOrCreate(['name' => $roleName]);
        echo "✅ Role created/found: {$roleName}\n";
    }
    
    echo "\n";
    
    // Create test admin user
    $adminUser = User::updateOrCreate(
        ['email' => 'admin@mediatest.com'],
        [
            'name' => 'Media Test Admin',
            'email' => 'admin@mediatest.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]
    );
    
    // Assign admin role
    $adminUser->assignRole('admin');
    
    echo "✅ Admin user created successfully!\n";
    echo "   📧 Email: admin@mediatest.com\n";
    echo "   🔑 Password: password123\n";
    echo "   👤 Role: admin\n\n";
    
    // Create test auditor user (cannot delete)
    $auditorUser = User::updateOrCreate(
        ['email' => 'auditor@mediatest.com'],
        [
            'name' => 'Media Test Auditor',
            'email' => 'auditor@mediatest.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]
    );
    
    // Assign auditor role
    $auditorUser->assignRole('auditor');
    
    echo "✅ Auditor user created successfully!\n";
    echo "   📧 Email: auditor@mediatest.com\n";
    echo "   🔑 Password: password123\n";
    echo "   👤 Role: auditor (cannot delete media)\n\n";
    
    echo "🎯 READY FOR TESTING!\n";
    echo "======================\n";
    echo "1. 🌐 Visit: http://localhost:8000/admin/login\n";
    echo "2. 🔐 Login with admin@mediatest.com / password123\n";
    echo "3. 🖼️  Navigate to Media Library: http://localhost:8000/admin/media\n";
    echo "4. 🧪 Test Edit and Delete buttons functionality\n\n";
    
} catch (Exception $e) {
    echo "❌ Error creating users: " . $e->getMessage() . "\n";
    exit(1);
}
?>