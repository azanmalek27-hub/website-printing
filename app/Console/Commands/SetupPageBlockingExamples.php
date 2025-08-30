<?php

namespace App\Console\Commands;

use App\Models\PageStatus;
use Illuminate\Console\Command;

class SetupPageBlockingExamples extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:page-blocking-examples';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up example blocked pages for testing the page management system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up page blocking examples...');

        // Create maintenance page for banner
        $bannerPage = PageStatus::updateOrCreate(
            [
                'route_name' => 'products.inkjet.banner',
                'page_url' => '/products/inkjet-printing/banner',
            ],
            [
                'page_title' => 'Inkjet Printing - Banner',
                'status' => 'maintenance',
                'message' => 'This page is currently under maintenance while we add exciting new features!',
                'allowed_ips' => ['127.0.0.1', '::1'],
                'allowed_roles' => ['super-admin', 'admin'],
                'blocked_at' => now(),
            ]
        );

        $this->line("✅ Created maintenance page for: {$bannerPage->page_title}");

        // Create construction page for poster  
        $posterPage = PageStatus::updateOrCreate(
            [
                'route_name' => 'products.inkjet.poster',
                'page_url' => '/products/inkjet-printing/poster',
            ],
            [
                'page_title' => 'Inkjet Printing - Poster',
                'status' => 'construction',
                'message' => 'We are building something amazing! This page will be available soon.',
                'blocked_at' => now(),
            ]
        );

        $this->line("✅ Created construction page for: {$posterPage->page_title}");

        // Create blocked page for sticker
        $stickerPage = PageStatus::updateOrCreate(
            [
                'route_name' => 'products.inkjet.sticker',
                'page_url' => '/products/inkjet-printing/sticker',
            ],
            [
                'page_title' => 'Inkjet Printing - Sticker',
                'status' => 'blocked',
                'message' => 'This page has been temporarily blocked for security reasons.',
                'allowed_roles' => ['super-admin'],
                'blocked_at' => now(),
            ]
        );

        $this->line("✅ Created blocked page for: {$stickerPage->page_title}");

        $this->info("\n🎉 Page blocking examples created successfully!");
        $this->line("\n📋 Test the following URLs:");
        $this->line("1. http://localhost:8000/products/inkjet-printing/banner (maintenance)");
        $this->line("2. http://localhost:8000/products/inkjet-printing/poster (construction)");
        $this->line("3. http://localhost:8000/products/inkjet-printing/sticker (blocked)");
        $this->line("4. http://localhost:8000/admin/super-admin/pages (management interface)");

        $this->newLine();
        $this->info("🔧 Super Admin Page Management System is ready to use!");
        
        return 0;
    }
}
