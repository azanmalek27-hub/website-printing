<?php

namespace App\Http\Middleware;

use App\Models\PageStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class CheckPageStatus
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip check for admin routes and API routes
        if ($request->is('admin/*') || $request->is('api/*')) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        $currentUrl = $request->path();

        // Find page status by route name or URL
        $pageStatus = PageStatus::where('route_name', $routeName)
            ->orWhere('page_url', $currentUrl)
            ->orWhere('page_url', '/' . $currentUrl)
            ->first();

        if (!$pageStatus) {
            return $next($request);
        }

        // Check if page is accessible
        $user = auth()->user();
        $ip = $request->ip();

        if (!$pageStatus->isAccessible($ip, $user)) {
            return $this->renderBlockedPage($pageStatus, $request);
        }

        return $next($request);
    }

    /**
     * Render the appropriate blocked page
     */
    private function renderBlockedPage(PageStatus $pageStatus, Request $request)
    {
        $statusCode = match($pageStatus->status) {
            'blocked' => 403,
            'maintenance' => 503,
            'construction' => 503,
            default => 503
        };

        $viewData = [
            'pageStatus' => $pageStatus,
            'title' => $pageStatus->page_title,
            'message' => $pageStatus->message ?: $this->getDefaultMessage($pageStatus->status),
            'status' => $pageStatus->status,
            'statusDisplay' => $pageStatus->status_display
        ];

        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'error' => true,
                'message' => $viewData['message'],
                'status' => $pageStatus->status,
                'page' => $pageStatus->page_title,
                'code' => $statusCode
            ], $statusCode);
        }

        // Return appropriate view
        $view = match($pageStatus->status) {
            'blocked' => 'errors.blocked',
            'maintenance' => 'errors.maintenance', 
            'construction' => 'errors.construction',
            default => 'errors.503'
        };

        // Fallback to generic error page if specific view doesn't exist
        if (!View::exists($view)) {
            $view = 'errors.page-blocked';
        }

        return response()->view($view, $viewData, $statusCode);
    }

    /**
     * Get default message for status
     */
    private function getDefaultMessage(string $status): string
    {
        return match($status) {
            'blocked' => 'This page has been temporarily blocked by administrators.',
            'maintenance' => 'This page is currently under maintenance. Please check back later.',
            'construction' => 'This page is under construction. We\'re working hard to bring you something amazing!',
            default => 'This page is temporarily unavailable.'
        };
    }
}