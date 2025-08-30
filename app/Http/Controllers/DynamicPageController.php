<?php

namespace App\Http\Controllers;

use App\Models\PageStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class DynamicPageController extends Controller
{
    /**
     * Handle dynamic page requests based on URL
     */
    public function show(Request $request, string $path = ''): View|Response
    {
        // Clean the path - remove leading/trailing slashes and normalize
        $cleanPath = '/' . trim($path, '/');
        if ($cleanPath === '/') {
            $cleanPath = '/';
        }

        // Find page in page_status table
        $pageStatus = PageStatus::where('page_url', $cleanPath)
                               ->where('is_managed', true)
                               ->first();

        if (!$pageStatus) {
            // If page not found, return 404
            abort(404, 'Page not found');
        }

        // Handle different page statuses
        switch ($pageStatus->status) {
            case 'active':
                return $this->showActivePage($pageStatus);
                
            case 'blocked':
                return $this->showBlockedPage($pageStatus);
                
            case 'maintenance':
                return $this->showMaintenancePage($pageStatus);
                
            case 'construction':
                return $this->showConstructionPage($pageStatus);
                
            case 'archived':
                return $this->showArchivedPage($pageStatus);
                
            default:
                abort(404, 'Page status not recognized');
        }
    }

    /**
     * Show active page
     */
    private function showActivePage(PageStatus $pageStatus): View
    {
        // Log page view
        \Log::info('Dynamic Page Viewed', [
            'page_id' => $pageStatus->id,
            'page_title' => $pageStatus->page_title,
            'page_url' => $pageStatus->page_url,
            'user_ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return view('dynamic-pages.active-safe', compact('pageStatus'));
    }

    /**
     * Show blocked page
     */
    private function showBlockedPage(PageStatus $pageStatus): Response
    {
        return response()->view('dynamic-pages.blocked-safe', compact('pageStatus'), 403);
    }

    /**
     * Show maintenance page
     */
    private function showMaintenancePage(PageStatus $pageStatus): Response
    {
        return response()->view('dynamic-pages.maintenance-safe', compact('pageStatus'), 503);
    }

    /**
     * Show construction page
     */
    private function showConstructionPage(PageStatus $pageStatus): Response
    {
        return response()->view('dynamic-pages.construction-safe', compact('pageStatus'), 503);
    }

    /**
     * Show archived page
     */
    private function showArchivedPage(PageStatus $pageStatus): Response
    {
        return response()->view('dynamic-pages.archived-safe', compact('pageStatus'), 410);
    }
}