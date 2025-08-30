<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\QuoteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Media Library API Routes
Route::middleware('auth:sanctum')->prefix('media')->name('api.media.')->group(function () {
    // Media Assets
    Route::get('/', [MediaController::class, 'index'])->name('index');
    Route::post('/', [MediaController::class, 'store'])->name('store'); 
    Route::get('/{mediaAsset}', [MediaController::class, 'show'])->name('show');
    
    // Media Attachments
    Route::post('/attach', [MediaController::class, 'attach'])->name('attach');
    Route::post('/detach', [MediaController::class, 'detach'])->name('detach');
    
    // Utilities
    Route::get('/{mediaAsset}/download', [MediaController::class, 'download'])->name('download');
    Route::get('/{mediaAsset}/usage', [MediaController::class, 'usage'])->name('usage');
});

// Quote Calculation API Routes - No throttling middleware to avoid rate limiter issues
Route::post('/quote/banner', [QuoteController::class, 'banner'])->name('api.quote.banner')->withoutMiddleware(['throttle:api']);
Route::post('/quote/{subcategory}', [QuoteController::class, 'inkjetSubcategory'])->name('api.quote.inkjet')->withoutMiddleware(['throttle:api']);