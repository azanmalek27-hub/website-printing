<?php
/**
 * Debug Media Buttons - Create minimal test script
 */

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use App\Models\MediaAsset;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "🔍 DEBUGGING MEDIA BUTTONS\n";
echo "===========================\n\n";

// Check if we have any media assets
$mediaCount = MediaAsset::count();
echo "📊 Media Assets in Database: {$mediaCount}\n\n";

if ($mediaCount > 0) {
    $media = MediaAsset::first();
    echo "🖼️ Sample Media Asset:\n";
    echo "   ID: {$media->id}\n";
    echo "   Title: {$media->title}\n";
    echo "   UUID: {$media->uuid}\n\n";
    
    // Show routes that should exist
    echo "🛣️ Expected Routes:\n";
    echo "   Edit: /admin/media/{$media->id}/edit\n";
    echo "   Delete: /admin/media/{$media->id} (DELETE method)\n\n";
} else {
    echo "⚠️ No media assets found. Creating sample data...\n";
    
    // Create sample media for testing
    $media = MediaAsset::create([
        'uuid' => \Illuminate\Support\Str::uuid(),
        'title' => 'Test Media for Debug',
        'original_filename' => 'test-debug.jpg',
        'mime' => 'image/jpeg',
        'size_bytes' => 1024000,
        'width' => 800,
        'height' => 600,
        'disk' => 'media',
        'path' => 'media/2025/08/test-debug.jpg',
        'original_path' => 'media/2025/08/test-debug.jpg',
        'created_by' => 1,
        'status' => 'active'
    ]);
    
    echo "✅ Created sample media with ID: {$media->id}\n\n";
}

echo "🧪 TESTING CHECKLIST:\n";
echo "======================\n";
echo "1. Open browser console (F12)\n";
echo "2. Visit: http://localhost:8000/admin/media\n";
echo "3. Check for JavaScript errors in console\n";
echo "4. Look for these elements in page source:\n";
echo "   - window.MediaLibrary object\n";
echo "   - deleteMedia function\n";
echo "   - data-action=\"delete\" buttons\n";
echo "5. Try clicking delete button and watch console\n\n";

echo "📝 DEBUGGING JAVASCRIPT:\n";
echo "=========================\n";
echo "If button not working, try in browser console:\n";
echo "1. Check: typeof deleteMedia\n";
echo "2. Check: window.MediaLibrary\n";
echo "3. Manual test: deleteMedia(1, 'Test Media')\n\n";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Media Buttons</title>
    <meta name="csrf-token" content="test-token">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .debug-button { 
            background: #dc2626; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            margin: 10px;
        }
        .debug-button:hover { background: #b91c1c; }
        .console { 
            background: #1f2937; 
            color: #10b981; 
            padding: 20px; 
            border-radius: 8px; 
            font-family: monospace; 
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>🔍 Media Button Debug Test</h1>
    
    <div class="console" id="console">
        <div>🚀 Debug Console Ready</div>
    </div>
    
    <button class="debug-button" onclick="testDeleteFunction(1, 'Test Media')">
        🧪 Test Delete Function
    </button>
    
    <button class="debug-button" onclick="showConfig()">
        📊 Show Configuration
    </button>
    
    <script>
        // Debug console
        function log(message) {
            const console = document.getElementById('console');
            console.innerHTML += '<div>' + new Date().toLocaleTimeString() + ' - ' + message + '</div>';
            console.scrollTop = console.scrollHeight;
        }
        
        // Media configuration (simple version)
        window.MediaLibrary = {
            baseUrl: 'http://localhost:8000/admin/media',
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.content || 'missing-token',
            routes: {
                edit: 'http://localhost:8000/admin/media/:id/edit',
                destroy: 'http://localhost:8000/admin/media/:id'
            }
        };
        
        // Simple delete function for testing
        function deleteMedia(mediaId, mediaTitle) {
            log('🗑️ deleteMedia called with ID: ' + mediaId + ', Title: ' + mediaTitle);
            
            if (!mediaId) {
                log('❌ Error: Media ID is missing');
                return false;
            }
            
            const confirmed = confirm('Anda pasti mahu memadam "' + (mediaTitle || 'media ini') + '"?');
            if (!confirmed) {
                log('❌ User cancelled deletion');
                return false;
            }
            
            const deleteUrl = window.MediaLibrary.routes.destroy.replace(':id', mediaId);
            log('🔗 DELETE URL: ' + deleteUrl);
            
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.MediaLibrary.csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                log('📡 Response status: ' + response.status);
                return response.json();
            })
            .then(data => {
                log('📦 Response data: ' + JSON.stringify(data));
                if (data.success) {
                    log('✅ Delete successful!');
                } else {
                    log('❌ Delete failed: ' + data.message);
                }
            })
            .catch(error => {
                log('❌ Fetch error: ' + error.message);
            });
            
            return false;
        }
        
        function testDeleteFunction(id, title) {
            log('🧪 Testing delete function...');
            deleteMedia(id, title);
        }
        
        function showConfig() {
            log('📊 MediaLibrary Config:');
            log(JSON.stringify(window.MediaLibrary, null, 2));
        }
        
        // Test on page load
        document.addEventListener('DOMContentLoaded', function() {
            log('✅ Page loaded, MediaLibrary initialized');
            log('🔧 CSRF Token: ' + window.MediaLibrary.csrfToken);
        });
    </script>
</body>
</html><?php

echo "\n🔧 DEBUG PAGE CREATED!\n";
echo "========================\n";
echo "Visit: http://localhost:8000/debug_media_buttons.php\n";
echo "Use this page to test JavaScript functions directly\n";

?>