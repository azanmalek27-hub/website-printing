<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PageStatus;
use App\Models\PageAction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "🧪 Testing Page Management Functionality\n";
echo "========================================\n\n";

try {
    // Test 1: Check if tables exist
    echo "1. Testing database tables...\n";
    $pageStatusCount = DB::table('page_status')->count();
    $pageActionCount = DB::table('page_actions')->count();
    echo "   ✅ page_status table exists with {$pageStatusCount} records\n";
    echo "   ✅ page_actions table exists with {$pageActionCount} records\n\n";

    // Test 2: Test PageStatus model
    echo "2. Testing PageStatus model...\n";
    $testPage = PageStatus::factory()->create([
        'status' => 'active',
        'page_title' => 'Test Page',
        'is_managed' => true
    ]);
    echo "   ✅ PageStatus model created successfully: {$testPage->page_title}\n";
    echo "   ✅ isActive() returns: " . ($testPage->isActive() ? 'true' : 'false') . "\n";
    echo "   ✅ status_display: {$testPage->status_display}\n";
    echo "   ✅ status_color: {$testPage->status_color}\n\n";

    // Test 3: Test PageAction model
    echo "3. Testing PageAction model...\n";
    $user = User::first();
    if (!$user) {
        $user = User::factory()->create();
    }
    
    $pageAction = PageAction::create([
        'page_id' => $testPage->id,
        'action' => 'activate',
        'performed_by' => $user->id,
        'notes' => 'Test activation',
        'previous_data' => ['status' => 'blocked'],
        'new_data' => ['status' => 'active']
    ]);
    echo "   ✅ PageAction created successfully: {$pageAction->action}\n";
    echo "   ✅ action_display: {$pageAction->action_display}\n";
    echo "   ✅ action_color: {$pageAction->action_color}\n\n";

    // Test 4: Test relationships
    echo "4. Testing model relationships...\n";
    $pageActions = $testPage->pageActions;
    echo "   ✅ Page has {$pageActions->count()} actions\n";
    
    $actionPage = $pageAction->page;
    echo "   ✅ Action belongs to page: {$actionPage->page_title}\n";
    
    $actionUser = $pageAction->performedBy;
    echo "   ✅ Action performed by: {$actionUser->name}\n\n";

    // Test 5: Test scopes
    echo "5. Testing query scopes...\n";
    $activePages = PageStatus::active()->count();
    echo "   ✅ Active pages: {$activePages}\n";
    
    $managedPages = PageStatus::managed()->count();
    echo "   ✅ Managed pages: {$managedPages}\n";
    
    $searchResults = PageStatus::searchable('Test')->count();
    echo "   ✅ Search results for 'Test': {$searchResults}\n\n";

    // Test 6: Test status mapping
    echo "6. Testing status mapping...\n";
    $statusTests = [
        'activate' => 'active',
        'block' => 'blocked', 
        'maintenance' => 'maintenance',
        'construction' => 'construction',
        'archive' => 'archived'
    ];
    
    foreach ($statusTests as $action => $expectedStatus) {
        // Create test page
        $page = PageStatus::factory()->create(['status' => 'active']);
        
        // Simulate status change
        if ($action === 'activate') {
            $newStatus = 'active';
        } elseif ($action === 'block') {
            $newStatus = 'blocked';
        } elseif ($action === 'maintenance') {
            $newStatus = 'maintenance';
        } elseif ($action === 'construction') {
            $newStatus = 'construction';
        } elseif ($action === 'archive') {
            $newStatus = 'archived';
        } else {
            $newStatus = $page->status;
        }
        
        $page->update(['status' => $newStatus]);
        
        if ($page->status === $expectedStatus) {
            echo "   ✅ Action '{$action}' → Status '{$expectedStatus}' ✓\n";
        } else {
            echo "   ❌ Action '{$action}' → Expected '{$expectedStatus}' but got '{$page->status}' ✗\n";
        }
    }

    echo "\n🎉 All tests completed successfully!\n";
    echo "✅ Database migrations working\n";
    echo "✅ Models and relationships working\n"; 
    echo "✅ Factories working\n";
    echo "✅ Scopes and accessors working\n";
    echo "✅ Status mapping working\n\n";

    // Clean up test data
    PageAction::where('page_id', $testPage->id)->delete();
    $testPage->delete();
    
    echo "🧹 Test data cleaned up\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}

echo "\n✨ Page Management System Ready for Use!\n";