<?php

/**
 * Test CreditTransaction Model
 * Quick test to see if the model works
 */

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel app
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n=== CREDIT TRANSACTION MODEL TEST ===\n";

try {
    // Test 1: Check if model can be instantiated
    $model = new App\Models\CreditTransaction();
    echo "\u2713 CreditTransaction model can be instantiated\n";
    
    // Test 2: Check if we can query the database
    $count = App\Models\CreditTransaction::count();
    echo "\u2713 Found $count credit transactions in database\n";
    
    // Test 3: Test the service
    $service = new App\Services\CreditSystemService();
    echo "\u2713 CreditSystemService can be instantiated\n";
    
    // Test 4: Test getCreditStatistics method
    $stats = $service->getCreditStatistics();
    echo "\u2713 getCreditStatistics method works\n";
    echo "   Statistics: " . json_encode($stats) . "\n";
    
    echo "\n\u2713 CREDIT SYSTEM IS WORKING! \u2713\n";
    
} catch (Exception $e) {
    echo "\u2717 Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
}

echo "\n=== TEST COMPLETE ===\n";
