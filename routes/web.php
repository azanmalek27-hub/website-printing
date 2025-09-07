<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ArtworkFileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\DataExportController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\RateLimitController;
use App\Http\Controllers\Admin\ReportingController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MediaTagController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Api\PriceCalculatorController;

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Product Pages
Route::get('/products/{slug}', [\App\Http\Controllers\ProductPageController::class, 'show'])->name('products.show');

// Inkjet Printing Subcategories
Route::get('/products/inkjet-printing/bunting', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.bunting');
Route::get('/products/inkjet-printing/banner', [\App\Http\Controllers\BannerConfiguratorController::class, 'show'])->name('products.inkjet.banner');
Route::get('/products/inkjet-printing/backdrop', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.backdrop');
Route::get('/products/inkjet-printing/billboard', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.billboard');
Route::get('/products/inkjet-printing/zigzag-banner', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.zigzag-banner');
Route::get('/products/inkjet-printing/poster', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.poster');
Route::get('/products/inkjet-printing/sticker', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.sticker');
Route::get('/products/inkjet-printing/signboard-printing-material', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.signboard-printing-material');
Route::get('/products/inkjet-printing/lightbox-printing-material', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.lightbox-printing-material');
Route::get('/products/inkjet-printing/fabric', [\App\Http\Controllers\ProductPageController::class, 'showInkjetSubcategory'])->name('products.inkjet.fabric');
Route::get('/user-guide', function () { return view('user-guide'); })->name('user-guide');
Route::get('/templates', function () { return view('templates'); })->name('templates');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/terms/printing', function () { return view('terms.printing'); })->name('terms.printing');

// Banner Configurator API Routes
Route::prefix('api/banner')->group(function () {
    Route::post('/calculate-pricing', [\App\Http\Controllers\BannerConfiguratorController::class, 'calculatePricing'])->name('banner.calculate-pricing');
    Route::post('/convert-units', [\App\Http\Controllers\BannerConfiguratorController::class, 'convertUnits'])->name('banner.convert-units');
    Route::post('/upload-artwork', [\App\Http\Controllers\BannerConfiguratorController::class, 'uploadArtwork'])->name('banner.upload-artwork');
    Route::delete('/artwork/{id}', [\App\Http\Controllers\BannerConfiguratorController::class, 'deleteArtwork'])->name('banner.delete-artwork');
    Route::post('/generate-quote', [\App\Http\Controllers\BannerConfiguratorController::class, 'generateQuote'])->name('banner.generate-quote');
    Route::post('/add-to-cart', [\App\Http\Controllers\BannerConfiguratorController::class, 'addToCart'])->name('banner.add-to-cart');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Customer Authentication
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('rate-limit:auth');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('rate-limit:auth');
    
    // Admin Authentication
    Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'login']);
});

// Logout routes
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Two-Factor Authentication Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/two-factor-challenge', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor-challenge', [TwoFactorController::class, 'verify'])->name('two-factor.verify');
    Route::get('/profile/two-factor', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/profile/two-factor', [TwoFactorController::class, 'confirm'])->name('two-factor.confirm');
    Route::delete('/profile/two-factor', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
    Route::get('/profile/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('two-factor.recovery-codes');
    Route::post('/profile/recovery-codes', [TwoFactorController::class, 'generateNewRecoveryCodes'])->name('two-factor.recovery-codes.generate');
});

// User Dashboard Routes
Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/orders', [UserController::class, 'orders'])->name('orders');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// Product Routes (Public)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products/{product}/calculate', [ProductController::class, 'calculatePrice'])->name('products.calculate');
Route::post('/api/convert-size', [ProductController::class, 'convertSize'])->name('api.convert-size');

// Enhanced Price Calculator API Routes
Route::prefix('api/calculator')->name('api.calculator.')->group(function () {
    Route::post('/calculate', [PriceCalculatorController::class, 'calculate'])->name('calculate');
    Route::get('/options', [PriceCalculatorController::class, 'getOptions'])->name('options');
    Route::post('/convert-units', [PriceCalculatorController::class, 'convertUnits'])->name('convert-units');
    Route::get('/presets', [PriceCalculatorController::class, 'presets'])->name('presets');
});

// Checkout & Payment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/process', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [\App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/failed', [\App\Http\Controllers\CheckoutController::class, 'failed'])->name('checkout.failed');
    Route::get('/orders/{order}/invoice', [\App\Http\Controllers\CheckoutController::class, 'invoice'])->name('orders.invoice');
});

// Payment Webhooks (no auth required)
Route::post('/webhook/payments/{gateway}', [\App\Http\Controllers\CheckoutController::class, 'webhook'])->name('payments.webhook');

// Simple Order Routes (New System like syprinting.com.my)
Route::middleware(['auth'])->group(function () {
    Route::get('/products/{product}/order', [\App\Http\Controllers\SimpleOrderController::class, 'showProduct'])->name('products.order');
    Route::post('/orders/instant', [\App\Http\Controllers\SimpleOrderController::class, 'createInstantOrder'])->name('orders.create-instant');
    Route::get('/orders/{order}/simple', [\App\Http\Controllers\SimpleOrderController::class, 'showOrder'])->name('orders.show-simple');
    Route::post('/orders/{order}/pay-credit', [\App\Http\Controllers\SimpleOrderController::class, 'payWithCredit'])->name('orders.pay-credit');
    Route::post('/orders/{order}/cancel', [\App\Http\Controllers\SimpleOrderController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/my-orders', [\App\Http\Controllers\SimpleOrderController::class, 'myOrders'])->name('my-orders');
    Route::post('/api/orders/instant-price', [\App\Http\Controllers\SimpleOrderController::class, 'getInstantPrice'])->name('api.orders.instant-price');
});

// Customer Dashboard and Order Management
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/refresh', [\App\Http\Controllers\Customer\CustomerController::class, 'dashboardRefresh'])->name('dashboard.refresh');
    
    // Orders
    Route::get('/orders', [\App\Http\Controllers\Customer\CustomerController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [\App\Http\Controllers\Customer\CustomerController::class, 'showOrder'])->name('orders.show');
    Route::get('/orders/{order}/items', [\App\Http\Controllers\Customer\CustomerController::class, 'getOrderItems'])->name('orders.items');
    Route::post('/orders/{order}/upload-artwork', [\App\Http\Controllers\Customer\CustomerController::class, 'uploadArtwork'])->name('orders.upload-artwork');
    
    // Profile and Account
    Route::get('/profile', [\App\Http\Controllers\Customer\CustomerController::class, 'profile'])->name('profile');
    Route::patch('/profile', [\App\Http\Controllers\Customer\CustomerController::class, 'updateProfile'])->name('profile.update');
    
    // Credit Management
    Route::get('/credit-history', [\App\Http\Controllers\Customer\CustomerController::class, 'creditHistory'])->name('credit-history');
    
    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\Customer\CustomerController::class, 'notifications'])->name('notifications');
});

// Original Order Routes (Keep for compatibility)
Route::middleware(['auth'])->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Enhanced Artwork Routes
Route::middleware(['auth'])->group(function () {
    // Original routes (keep compatibility)
    Route::post('/artwork-files', [ArtworkFileController::class, 'store'])->middleware('rate-limit:upload')->name('artwork-files.store');
    Route::delete('/artwork-files/{artworkFile}', [ArtworkFileController::class, 'destroy'])->name('artwork-files.destroy');
    Route::get('/artwork-files/{artworkFile}/download', [ArtworkFileController::class, 'download'])->name('artwork-files.download');
    
    // Enhanced artwork management
    Route::post('/order-items/{orderItem}/artwork', [\App\Http\Controllers\ArtworkController::class, 'upload'])->middleware('rate-limit:upload')->name('artwork.upload');
    Route::post('/artwork/{artworkFile}/proof', [\App\Http\Controllers\ArtworkController::class, 'generateProof'])->name('artwork.proof.generate');
    Route::patch('/artwork/{artworkFile}/proof-status', [\App\Http\Controllers\ArtworkController::class, 'updateProofStatus'])->name('artwork.proof.status');
    Route::get('/artwork/{artworkFile}/proof-download', [\App\Http\Controllers\ArtworkController::class, 'downloadProof'])->name('artwork.proof.download');
    Route::get('/artwork/{artworkFile}/original', [\App\Http\Controllers\ArtworkController::class, 'downloadOriginal'])->name('artwork.original.download');
    Route::get('/artwork/{artworkFile}/analysis', [\App\Http\Controllers\ArtworkController::class, 'getAnalysis'])->name('artwork.analysis');
    Route::delete('/artwork/{artworkFile}', [\App\Http\Controllers\ArtworkController::class, 'destroy'])->name('artwork.destroy');
    
    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::patch('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::patch('/notifications/{notification}/mark-unread', [NotificationController::class, 'markAsUnread'])->name('notifications.mark-unread');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/bulk-action', [NotificationController::class, 'bulkAction'])->name('notifications.bulk-action');
    Route::get('/notifications/preferences', [NotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::post('/notifications/preferences', [NotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');
    
    // API Routes for AJAX
    Route::get('/api/notifications/recent', [NotificationController::class, 'getRecent'])->name('api.notifications.recent');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('api.notifications.unread-count');
});

// Admin Panel Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/enterprise', [AdminController::class, 'enterpriseOverview'])->name('enterprise');
    
    // Orders Management
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderManagementController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [\App\Http\Controllers\Admin\OrderManagementController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/bulk-status', [\App\Http\Controllers\Admin\OrderManagementController::class, 'bulkUpdateStatus'])->name('orders.bulk-status');
    Route::post('/orders/order-items/{orderItem}/approve-artwork', [\App\Http\Controllers\Admin\OrderManagementController::class, 'approveArtwork'])->name('orders.approve-artwork');
    Route::post('/orders/order-items/{orderItem}/reject-artwork', [\App\Http\Controllers\Admin\OrderManagementController::class, 'rejectArtwork'])->name('orders.reject-artwork');
    Route::get('/orders/artwork-files/{artworkFile}/download', [\App\Http\Controllers\Admin\OrderManagementController::class, 'downloadArtwork'])->name('orders.download-artwork');
    Route::post('/orders/{order}/notes', [\App\Http\Controllers\Admin\OrderManagementController::class, 'addNotes'])->name('orders.add-notes');
    Route::get('/orders/production-report', [\App\Http\Controllers\Admin\OrderManagementController::class, 'productionReport'])->name('orders.production-report');
    Route::get('/orders/export', [\App\Http\Controllers\Admin\OrderManagementController::class, 'exportOrders'])->name('orders.export');
    Route::get('/orders/statistics', [\App\Http\Controllers\Admin\OrderManagementController::class, 'getStatistics'])->name('orders.statistics');
    
    // Customer Management
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::get('/customers/{user}', [AdminController::class, 'showCustomer'])->name('customers.show');
    Route::patch('/customers/{user}', [AdminController::class, 'updateCustomer'])->name('customers.update');
    Route::delete('/customers/{user}', [AdminController::class, 'deleteCustomer'])->name('customers.delete');
    Route::patch('/customers/{user}/tier', [AdminController::class, 'updateCustomerTier'])->name('customers.tier');
    
    // Product Management (Original)
    Route::get('/products-old', [AdminController::class, 'products'])->name('products.old');
    Route::get('/products-old/{product}', [AdminController::class, 'showProduct'])->name('products.old.show');
    Route::post('/products-old', [AdminController::class, 'storeProduct'])->name('products.old.store');
    Route::patch('/products-old/{product}', [AdminController::class, 'updateProduct'])->name('products.old.update');
    Route::delete('/products-old/{product}', [AdminController::class, 'deleteProduct'])->name('products.old.delete');
    
    // Product Pages Management (New)
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    
    // Materials Management
    Route::get('/materials', [AdminController::class, 'materials'])->name('materials');
    Route::post('/materials', [AdminController::class, 'storeMaterial'])->name('materials.store');
    Route::patch('/materials/{material}', [AdminController::class, 'updateMaterial'])->name('materials.update');
    Route::delete('/materials/{material}', [AdminController::class, 'deleteMaterial'])->name('materials.delete');
    
    // Machines Management
    Route::get('/machines', [AdminController::class, 'machines'])->name('machines');
    Route::post('/machines', [AdminController::class, 'storeMachine'])->name('machines.store');
    Route::patch('/machines/{machine}', [AdminController::class, 'updateMachine'])->name('machines.update');
    Route::delete('/machines/{machine}', [AdminController::class, 'deleteMachine'])->name('machines.delete');
    
    // Service Levels Management
    Route::get('/service-levels', [AdminController::class, 'serviceLevels'])->name('service-levels');
    Route::get('/service-levels/{serviceLevel}', [AdminController::class, 'showServiceLevel'])->name('service-levels.show');
    Route::post('/service-levels', [AdminController::class, 'storeServiceLevel'])->name('service-levels.store');
    Route::patch('/service-levels/{serviceLevel}', [AdminController::class, 'updateServiceLevel'])->name('service-levels.update');
    Route::delete('/service-levels/{serviceLevel}', [AdminController::class, 'deleteServiceLevel'])->name('service-levels.delete');
    
    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Credit Management
    Route::get('/credits', [\App\Http\Controllers\Admin\CreditManagementController::class, 'index'])->name('credits.index');
    Route::get('/credits/users/{user}', [\App\Http\Controllers\Admin\CreditManagementController::class, 'showUser'])->name('credits.user');
    Route::post('/credits/add', [\App\Http\Controllers\Admin\CreditManagementController::class, 'addCredits'])->name('credits.add');
    Route::post('/credits/deduct', [\App\Http\Controllers\Admin\CreditManagementController::class, 'deductCredits'])->name('credits.deduct');
    Route::get('/credits/search-users', [\App\Http\Controllers\Admin\CreditManagementController::class, 'searchUsers'])->name('credits.search-users');
    Route::post('/credits/bulk-operation', [\App\Http\Controllers\Admin\CreditManagementController::class, 'bulkOperation'])->name('credits.bulk-operation');
    Route::get('/credits/export', [\App\Http\Controllers\Admin\CreditManagementController::class, 'exportTransactions'])->name('credits.export');
    Route::get('/credits/statistics', [\App\Http\Controllers\Admin\CreditManagementController::class, 'getStatistics'])->name('credits.statistics');
    
    // Website Content Management
    Route::get('/website-content', [AdminController::class, 'websiteContent'])->name('website-content');
    Route::post('/website-content', [AdminController::class, 'updateWebsiteContent'])->name('website-content.update');
    
    // System Configuration
    Route::get('/system-config', [AdminController::class, 'systemConfig'])->name('system-config');
    Route::post('/system-config', [AdminController::class, 'updateSystemConfig'])->name('system-config.update');
    
    // Security Features Routes (placeholders for enterprise features)
    Route::get('/security/2fa', function() { return view('admin.security.2fa'); })->name('security.2fa');
    Route::get('/security/ip-control', function() { return view('admin.security.ip-control'); })->name('security.ip-control');
    Route::get('/security/login-attempts', function() { return view('admin.security.login-attempts'); })->name('security.login-attempts');
    Route::get('/security/events', function() { return view('admin.security.events'); })->name('security.events');
    
    // Notifications Routes (placeholders)
    Route::get('/notifications-admin', function() { return view('admin.notifications.index'); })->name('notifications.admin');
    
    // Artwork File Management
    Route::get('/artwork-files', [ArtworkFileController::class, 'index'])->name('artwork-files.index');
    Route::get('/artwork-files/{artworkFile}', [ArtworkFileController::class, 'show'])->name('artwork-files.show');
    Route::patch('/artwork-files/{artworkFile}/status', [ArtworkFileController::class, 'updateStatus'])->name('artwork-files.status');
    
    // Admin Notification Testing
    Route::post('/notifications/test', [NotificationController::class, 'testNotification'])->name('notifications.test');
    
    // Email Management
    Route::get('/emails', [EmailController::class, 'index'])->name('emails.index');
    Route::get('/emails/compose', [EmailController::class, 'compose'])->name('emails.compose');
    Route::post('/emails/send', [EmailController::class, 'send'])->name('emails.send');
    Route::post('/emails/preview', [EmailController::class, 'preview'])->name('emails.preview');
    Route::get('/emails/maintenance', [EmailController::class, 'maintenance'])->name('emails.maintenance');
    Route::post('/emails/maintenance', [EmailController::class, 'sendMaintenance'])->name('emails.send-maintenance');
    Route::get('/emails/settings', [EmailController::class, 'settings'])->name('emails.settings');
    Route::post('/emails/test', [EmailController::class, 'testEmail'])->name('emails.test');
    
    // Data Export Management
    Route::get('/exports', [DataExportController::class, 'index'])->name('exports.index');
    Route::post('/exports/export', [DataExportController::class, 'export'])->name('exports.export');
    Route::get('/exports/download/{filename}', [DataExportController::class, 'download'])->name('exports.download');
    Route::delete('/exports/delete/{filename}', [DataExportController::class, 'delete'])->name('exports.delete');
    Route::post('/exports/cleanup', [DataExportController::class, 'cleanup'])->name('exports.cleanup');
    Route::get('/exports/schedule', [DataExportController::class, 'schedule'])->name('exports.schedule');
    Route::post('/exports/schedule', [DataExportController::class, 'saveSchedule'])->name('exports.save-schedule');
    Route::post('/exports/preview', [DataExportController::class, 'preview'])->name('exports.preview');
    Route::post('/exports/bulk', [DataExportController::class, 'bulkExport'])->name('exports.bulk');
    
    // Audit Log Management
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
    Route::get('/audit-logs/statistics', [AuditLogController::class, 'statistics'])->name('audit-logs.statistics');
    Route::post('/audit-logs/cleanup', [AuditLogController::class, 'cleanup'])->name('audit-logs.cleanup');
    
    // Rate Limit Management
    Route::get('/rate-limits', [RateLimitController::class, 'index'])->name('rate-limits.index');
    Route::get('/rate-limits/dashboard', [RateLimitController::class, 'dashboard'])->name('rate-limits.dashboard');
    Route::post('/rate-limits/check-status', [RateLimitController::class, 'checkStatus'])->name('rate-limits.check-status');
    Route::post('/rate-limits/clear', [RateLimitController::class, 'clearLimit'])->name('rate-limits.clear');
    Route::post('/rate-limits/blacklist-status', [RateLimitController::class, 'blacklistStatus'])->name('rate-limits.blacklist-status');
    Route::get('/rate-limits/violators', [RateLimitController::class, 'violators'])->name('rate-limits.violators');
    Route::post('/rate-limits/test', [RateLimitController::class, 'testRateLimit'])->name('rate-limits.test');
    Route::get('/rate-limits/export', [RateLimitController::class, 'exportStats'])->name('rate-limits.export');
    Route::get('/rate-limits/settings', [RateLimitController::class, 'settings'])->name('rate-limits.settings');
    Route::post('/rate-limits/settings', [RateLimitController::class, 'updateSettings'])->name('rate-limits.update-settings');
    
    // Advanced Reporting Dashboard
    Route::get('/reports', [ReportingController::class, 'dashboard'])->name('reports.dashboard');
    Route::get('/reports/revenue', [ReportingController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/customers', [ReportingController::class, 'customers'])->name('reports.customers');
    Route::get('/reports/orders', [ReportingController::class, 'orders'])->name('reports.orders');
    Route::get('/reports/products', [ReportingController::class, 'products'])->name('reports.products');
    Route::get('/reports/security', [ReportingController::class, 'security'])->name('reports.security');
    Route::get('/reports/custom', [ReportingController::class, 'custom'])->name('reports.custom');
    Route::post('/reports/custom', [ReportingController::class, 'custom'])->name('reports.custom.generate');
    Route::get('/reports/kpis', [ReportingController::class, 'kpis'])->name('reports.kpis');
    Route::get('/reports/chart-data', [ReportingController::class, 'chartData'])->name('reports.chart-data');
    Route::get('/reports/export', [ReportingController::class, 'export'])->name('reports.export');
    Route::get('/reports/real-time', [ReportingController::class, 'realTime'])->name('reports.real-time');
    Route::get('/reports/compare', [ReportingController::class, 'comparePerformance'])->name('reports.compare');
    
    // Media Library Routes
    Route::prefix('media')->name('media.')->group(function () {
        // Media Asset Management
        Route::get('/', [MediaController::class, 'index'])->name('index');
        Route::get('/upload', [MediaController::class, 'create'])->name('create');
        Route::post('/upload', [MediaController::class, 'store'])->name('store');
        Route::get('/{mediaAsset}', [MediaController::class, 'show'])->name('show');
        Route::get('/{mediaAsset}/edit', [MediaController::class, 'edit'])->name('edit');
        Route::put('/{mediaAsset}', [MediaController::class, 'update'])->name('update');
        Route::post('/{mediaAsset}/replace', [MediaController::class, 'replace'])->name('replace');
        Route::post('/{mediaAsset}/rollback', [MediaController::class, 'rollback'])->name('rollback');
        Route::delete('/bulk-delete', [MediaController::class, 'bulkDelete'])->name('bulk-delete');
        Route::delete('/{mediaAsset}', [MediaController::class, 'destroy'])->name('destroy');
        
        // Media Picker API
        Route::get('/picker/data', [MediaController::class, 'picker'])->name('picker');
        
        // Media Tags Management  
        Route::prefix('tags')->name('tags.')->group(function () {
            Route::get('/', [MediaTagController::class, 'index'])->name('index');
            Route::post('/', [MediaTagController::class, 'store'])->name('store');
            Route::put('/{tag}', [MediaTagController::class, 'update'])->name('update');
            Route::delete('/{tag}', [MediaTagController::class, 'destroy'])->name('destroy');
            Route::get('/search', [MediaTagController::class, 'search'])->name('search');
            Route::post('/update-usage-counts', [MediaTagController::class, 'updateUsageCounts'])->name('update-usage-counts');
        });
    });
});

// Super Admin Routes (Permission-based access for flexibility)
Route::middleware(['auth', 'permission:manage-pages|role:super-admin'])->prefix('admin/super-admin')->name('admin.super-admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/refresh-stats', [SuperAdminController::class, 'refreshStats'])->name('refresh-stats');
    Route::post('/health-check', [SuperAdminController::class, 'healthCheck'])->name('health-check');
    Route::post('/clear-cache', [SuperAdminController::class, 'clearCache'])->name('clear-cache');
    
    // User Management
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/data', [SuperAdminController::class, 'usersData'])->name('users.data');
    Route::post('/users', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [SuperAdminController::class, 'destroyUser'])->name('users.destroy');
    Route::post('/users/{user}/toggle-status', [SuperAdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::post('/users/bulk-action', [SuperAdminController::class, 'bulkUserAction'])->name('users.bulk-action');
    
    // Security Center
    Route::get('/security', [SuperAdminController::class, 'security'])->name('security');
    Route::get('/security/sessions', [SuperAdminController::class, 'getActiveSessions'])->name('security.sessions');
    Route::get('/security/audit', [SuperAdminController::class, 'getAuditLog'])->name('security.audit');
    Route::post('/security/terminate-session/{session}', [SuperAdminController::class, 'terminateSession'])->name('security.terminate-session');
    Route::get('/security/export-audit', [SuperAdminController::class, 'exportAuditLog'])->name('security.export-audit');
    Route::get('/security/stats', [SuperAdminController::class, 'getSecurityStats'])->name('security.stats');
    
    // Database Management
    Route::get('/database', [SuperAdminController::class, 'database'])->name('database');
    Route::get('/database/tables', [SuperAdminController::class, 'getDatabaseTables'])->name('database.tables');
    Route::post('/database/optimize', [SuperAdminController::class, 'optimizeDatabase'])->name('database.optimize');
    Route::post('/database/optimize-table', [SuperAdminController::class, 'optimizeTable'])->name('database.optimize-table');
    Route::get('/database/backup', [SuperAdminController::class, 'downloadDatabaseBackup'])->name('database.backup');
    Route::post('/database/query', [SuperAdminController::class, 'executeQuery'])->name('database.query');
    Route::get('/database/export-table/{table}', [SuperAdminController::class, 'exportTable'])->name('database.export-table');
    
    // Backup & Restore
    Route::get('/backups', [SuperAdminController::class, 'backups'])->name('backups');
    Route::get('/backups/list', [SuperAdminController::class, 'getBackupsList'])->name('backups.list');
    Route::post('/backups/create', [SuperAdminController::class, 'createBackup'])->name('backups.create');
    Route::get('/backups/progress/{backup}', [SuperAdminController::class, 'getBackupProgress'])->name('backups.progress');
    Route::get('/backups/download/{backup}', [SuperAdminController::class, 'downloadBackup'])->name('backups.download');
    Route::delete('/backups/{backup}', [SuperAdminController::class, 'deleteBackup'])->name('backups.delete');
    Route::get('/backups/restore-options', [SuperAdminController::class, 'getRestoreOptions'])->name('backups.restore-options');
    Route::post('/backups/restore', [SuperAdminController::class, 'restoreBackup'])->name('backups.restore');
    
    // System Logs
    Route::get('/logs', [SuperAdminController::class, 'logs'])->name('logs');
    Route::get('/logs/live', [SuperAdminController::class, 'getLiveLogs'])->name('logs.live');
    Route::get('/logs/application', [SuperAdminController::class, 'getApplicationLogs'])->name('logs.application');
    Route::get('/logs/errors', [SuperAdminController::class, 'getErrorLogs'])->name('logs.errors');
    Route::get('/logs/access', [SuperAdminController::class, 'getAccessLogs'])->name('logs.access');
    Route::get('/logs/security', [SuperAdminController::class, 'getSecurityLogs'])->name('logs.security');
    Route::post('/logs/clear', [SuperAdminController::class, 'clearLogs'])->name('logs.clear');
    Route::get('/logs/export', [SuperAdminController::class, 'exportLogs'])->name('logs.export');
    
    // System Maintenance
    Route::post('/maintenance/optimize', [SuperAdminController::class, 'systemOptimization'])->name('maintenance.optimize');
    Route::post('/maintenance/clear-cache', [SuperAdminController::class, 'clearSystemCache'])->name('maintenance.clear-cache');
    Route::post('/maintenance/restart-services', [SuperAdminController::class, 'restartServices'])->name('maintenance.restart-services');
    Route::get('/maintenance/system-info', [SuperAdminController::class, 'getSystemInfo'])->name('maintenance.system-info');
    
    // Page Management Routes
    Route::get('/pages', [SuperAdminController::class, 'pageManagement'])->name('pages');
    Route::get('/pages/create', [SuperAdminController::class, 'createPage'])->name('pages.create');
    Route::post('/pages', [SuperAdminController::class, 'storePage'])->name('pages.store');
    Route::put('/pages/{id}', [SuperAdminController::class, 'updatePageStatus'])->name('pages.update');
    Route::post('/pages/toggle-status', [SuperAdminController::class, 'togglePageStatus'])->name('pages.toggle-status');
    Route::delete('/pages/{id}', [SuperAdminController::class, 'deletePageStatus'])->name('pages.delete');
    
    // New Page Management API Routes
    Route::get('/pages/all', [SuperAdminController::class, 'getAllPages'])->name('pages.all');
    Route::get('/pages/managed', [SuperAdminController::class, 'getManagedPages'])->name('pages.managed');
    Route::post('/pages/actions', [SuperAdminController::class, 'processPageActions'])->name('pages.actions');
});

// ========================================================================================
// DYNAMIC PAGE ROUTES - MUST BE AT THE VERY END TO AVOID ROUTE CONFLICTS
// ========================================================================================

// Catch-all route for dynamic pages managed through page management system
// This route MUST be the last route defined to avoid interfering with other routes
Route::get('/{path}', [\App\Http\Controllers\DynamicPageController::class, 'show'])
    ->where('path', '.*')
    ->name('dynamic-pages.show');