<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

class RegisterPagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'pages:register {--dry-run : Show pages that would be registered without actually adding them}';

    /**
     * The console command description.
     */
    protected $description = 'Register all public pages in the page management system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Discovering public pages...');

        $routes = Route::getRoutes();
        $publicPages = [];

        // Discover all public pages
        foreach ($routes as $route) {
            $uri = $route->uri();
            $methods = $route->methods();
            $name = $route->getName();
            
            // Only process GET routes
            if (!in_array('GET', $methods)) {
                continue;
            }
            
            // Skip admin, api, webhook, and dynamic parameter routes
            if (preg_match('/^(admin|api|webhook)\//', $uri) || 
                strpos($uri, '{') !== false || 
                $uri === '{path}') {
                continue;
            }
            
            // Add leading slash if not present
            $url = '/' . ltrim($uri, '/');
            if ($url === '/') {
                $url = '/';
            }
            
            // Determine page title
            $title = '';
            if ($name) {
                $title = ucwords(str_replace(['.', '-', '_'], ' ', $name));
            } else {
                $title = ucwords(str_replace(['-', '_'], ' ', basename($uri)));
            }
            
            $publicPages[] = [
                'page_url' => $url,
                'page_title' => $title,
                'route_name' => $name ?: str_replace(['/', '-'], ['.', '.'], trim($uri, '/'))
            ];
        }

        $this->info('📋 Found ' . count($publicPages) . ' public pages');

        // Check existing pages
        $existingPages = DB::table('page_status')->pluck('page_url')->toArray();
        $newPages = [];

        foreach ($publicPages as $page) {
            if (!in_array($page['page_url'], $existingPages)) {
                $newPages[] = $page;
            }
        }

        if (empty($newPages)) {
            $this->info('✅ All pages are already registered in page management!');
            return Command::SUCCESS;
        }

        $this->info('📝 Found ' . count($newPages) . ' new pages to register:');

        // Show pages to be registered
        $headers = ['URL', 'Title', 'Route Name'];
        $tableData = [];
        
        foreach ($newPages as $page) {
            $tableData[] = [
                $page['page_url'],
                $page['page_title'],
                $page['route_name']
            ];
        }
        
        $this->table($headers, $tableData);

        if ($this->option('dry-run')) {
            $this->info('🧪 Dry run mode - no pages were added to database');
            return Command::SUCCESS;
        }

        // Confirm before proceeding
        if (!$this->confirm('Do you want to register these pages in page management?')) {
            $this->info('❌ Registration cancelled');
            return Command::SUCCESS;
        }

        // Register new pages
        $inserted = 0;
        $errors = 0;

        foreach ($newPages as $page) {
            try {
                DB::table('page_status')->insert([
                    'page_url' => $page['page_url'],
                    'page_title' => $page['page_title'],
                    'route_name' => $page['route_name'],
                    'status' => 'active', // Default to active
                    'is_managed' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $this->line('✅ Added: ' . $page['page_url']);
                $inserted++;
            } catch (\Exception $e) {
                $this->error('❌ Error adding ' . $page['page_url'] . ': ' . $e->getMessage());
                $errors++;
            }
        }

        // Summary
        $this->info("\n📊 Registration Summary:");
        $this->info("✅ Successfully added: $inserted pages");
        
        if ($errors > 0) {
            $this->error("❌ Errors: $errors pages");
        }
        
        $totalPages = DB::table('page_status')->count();
        $this->info("📋 Total pages in page management: $totalPages");

        if ($inserted > 0) {
            $this->info("\n🎉 Page registration completed successfully!");
            $this->info("💡 You can now manage these pages at /admin/super-admin/pages");
        }

        return Command::SUCCESS;
    }
}