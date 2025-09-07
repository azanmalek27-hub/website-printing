# Page Management System - Developer Guide

## Overview
This system automatically tracks and manages all public pages in the application through a comprehensive page management interface.

## System Components

### 1. Dynamic Page Controller (`app/Http/Controllers/DynamicPageController.php`)
- Handles all dynamically managed pages based on status
- Supports: active, blocked, maintenance, construction, archived
- Returns proper HTTP status codes (200, 403, 503, 410)

### 2. Page Management Interface
- Admin access: `/admin/super-admin/pages`
- Allows changing page status, titles, messages
- Real-time status updates

### 3. Database Table: `page_status`
- Tracks all public pages
- Fields: page_url, page_title, route_name, status, message, is_managed

### 4. Route Integration
- Catch-all route in `web.php`: `Route::get('/{path}', [DynamicPageController::class, 'show'])`
- ProductPageController checks page status before rendering

## Adding New Pages

### Automatic Registration
When adding new routes, run this command to auto-register them:

```bash
php artisan pages:register
```

Options:
- `--dry-run` : Preview pages that would be added without making changes

### Manual Registration
New pages are automatically set to 'active' status. To manually add a page:

```php
use Illuminate\Support\Facades\DB;

DB::table('page_status')->insert([
    'page_url' => '/your-new-page',
    'page_title' => 'Your Page Title',
    'route_name' => 'your.route.name',
    'status' => 'active',
    'is_managed' => true,
    'created_at' => now(),
    'updated_at' => now()
]);
```

## Page Statuses

| Status | HTTP Code | Description |
|--------|-----------|-------------|
| active | 200 | Normal page display |
| blocked | 403 | Access forbidden |
| maintenance | 503 | Under maintenance |
| construction | 503 | Under construction |
| archived | 410 | Page archived/gone |

## Status Views
All status views are located in `resources/views/dynamic-pages/`:
- `active-safe.blade.php` - Active page template
- `blocked-safe.blade.php` - Blocked page template  
- `maintenance-safe.blade.php` - Maintenance page template
- `construction-safe.blade.php` - Construction page template
- `archived-safe.blade.php` - Archived page template

## Commands

### Register New Pages
```bash
php artisan pages:register [--dry-run]
```
Discovers and registers all public GET routes in the page management system.

## Current System Stats
- **Total Pages Monitored**: 43
- **Active Pages**: 34
- **Non-Active Pages**: 9
- **Coverage**: 100% of public routes

## Important Notes

1. **Route Priority**: The catch-all dynamic route is placed at the end of `web.php` to avoid conflicts
2. **ProductPageController Integration**: Checks page status before rendering product pages
3. **Admin Access**: Only super-admin and admin roles can manage pages
4. **Real-time Updates**: Status changes are immediate without cache clearing needed

## Monitoring
All public pages are now tracked in the page management system. Any new routes added should be registered using the `pages:register` command to maintain full coverage.

# Automated Git Workflow - MANDATORY RULE

## WAJIB: Automated Git Operations
**IMPORTANT**: Every time code changes are made, you MUST run the automated git workflow to commit and push changes.

### Available Commands:
1. **Batch File**: Run `auto-commit.bat` (Windows)
2. **Manual Commands**: 
   ```bash
   git add .
   git commit -m "Your commit message"
   git push origin master
   ```

### Repository Information:
- **Remote**: https://github.com/azanmalek27-hub/website-printing.git
- **Branch**: master
- **Owner**: azanmalek27-hub

### Rules:
1. **MANDATORY**: Always run git add, commit, and push after any code changes
2. **Auto-commit script**: Use `auto-commit.bat` for automated workflow
3. **Commit Messages**: Use descriptive messages or allow auto-generated timestamps
4. **No Exceptions**: This rule applies to ALL code modifications

### Usage:
- Double-click `auto-commit.bat` to run automated workflow
- Script will automatically add, commit with timestamp, and push to GitHub
- Can provide custom commit message when prompted