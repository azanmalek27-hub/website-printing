<?php
require_once 'vendor/autoload.php';

use App\Models\MediaAsset;

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "🔍 DEBUGGING MEDIA ID 18\n";
echo "========================\n\n";

// Check if media ID 18 exists
$media = MediaAsset::find(18);
if ($media) {
    echo "✅ Media ID 18 EXISTS\n";
    echo "   UUID: {$media->uuid}\n";
    echo "   Title: {$media->title}\n";
    echo "   Status: {$media->status}\n";
    echo "   Created: {$media->created_at}\n\n";
} else {
    echo "❌ Media ID 18 NOT FOUND\n\n";
}

// List all available media IDs
echo "📊 ALL AVAILABLE MEDIA IDs:\n";
echo "============================\n";
$allMedia = MediaAsset::select('id', 'title', 'status')->get();
foreach ($allMedia as $m) {
    echo "   ID: {$m->id} - {$m->title} ({$m->status})\n";
}

echo "\n🛣️ ROUTE DEBUG:\n";
echo "================\n";
echo "Expected Route: DELETE /admin/media/{mediaAsset}\n";
echo "Where {mediaAsset} should be the ID or UUID\n\n";

// Check route model binding
echo "🔧 ROUTE MODEL BINDING CHECK:\n";
echo "==============================\n";
echo "Laravel uses route model binding for MediaAsset\n";
echo "Check if MediaAsset model has custom route key...\n\n";

try {
    $testMedia = MediaAsset::first();
    if ($testMedia) {
        echo "Sample Media Route Key: " . $testMedia->getRouteKey() . "\n";
        echo "Sample Media Route Key Name: " . $testMedia->getRouteKeyName() . "\n";
    }
} catch (Exception $e) {
    echo "Error checking route key: " . $e->getMessage() . "\n";
}
?>