<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $query = UserNotification::where('user_id', Auth::id())
                                ->active()
                                ->orderBy('is_important', 'desc')
                                ->orderBy('created_at', 'desc');

        // Filter by category
        if ($request->has('category') && $request->category !== '') {
            $query->where('category', $request->category);
        }

        // Filter by read status
        if ($request->has('read_status') && $request->read_status !== '') {
            if ($request->read_status === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->read_status === 'read') {
                $query->where('is_read', true);
            }
        }

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        $notifications = $query->paginate(20);
        
        $stats = [
            'total' => UserNotification::where('user_id', Auth::id())->active()->count(),
            'unread' => UserNotification::where('user_id', Auth::id())->unread()->active()->count(),
            'important' => UserNotification::where('user_id', Auth::id())->important()->active()->count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    public function show(UserNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        // Mark as read when viewed
        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        return view('notifications.show', compact('notification'));
    }

    public function markAsRead(UserNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        }

        return back()->with('success', 'Notification marked as read');
    }

    public function markAsUnread(UserNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsUnread();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as unread'
            ]);
        }

        return back()->with('success', 'Notification marked as unread');
    }

    public function markAllAsRead()
    {
        $count = $this->notificationService->markAllAsRead(Auth::id());

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} notifications marked as read",
                'count' => $count
            ]);
        }

        return back()->with('success', "{$count} notifications marked as read");
    }

    public function destroy(UserNotification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification deleted'
            ]);
        }

        return back()->with('success', 'Notification deleted');
    }

    public function getUnreadCount()
    {
        $count = $this->notificationService->getUnreadCount(Auth::id());

        return response()->json([
            'count' => $count
        ]);
    }

    public function getRecent(Request $request)
    {
        $limit = $request->get('limit', 10);
        $notifications = $this->notificationService->getRecentNotifications(Auth::id(), $limit);

        return response()->json([
            'notifications' => $notifications->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'category' => $notification->category,
                    'is_read' => $notification->is_read,
                    'is_important' => $notification->is_important,
                    'time_ago' => $notification->time_ago,
                    'type_icon' => $notification->type_icon,
                    'category_icon' => $notification->category_icon,
                    'type_color' => $notification->type_color,
                    'created_at' => $notification->created_at,
                ];
            }),
            'unread_count' => $this->notificationService->getUnreadCount(Auth::id())
        ]);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:mark_read,mark_unread,delete',
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'integer|exists:user_notifications,id'
        ]);

        $notifications = UserNotification::whereIn('id', $request->notification_ids)
                                        ->where('user_id', Auth::id())
                                        ->get();

        $count = 0;
        foreach ($notifications as $notification) {
            switch ($request->action) {
                case 'mark_read':
                    if (!$notification->is_read) {
                        $notification->markAsRead();
                        $count++;
                    }
                    break;
                case 'mark_unread':
                    if ($notification->is_read) {
                        $notification->markAsUnread();
                        $count++;
                    }
                    break;
                case 'delete':
                    $notification->delete();
                    $count++;
                    break;
            }
        }

        $actionMessages = [
            'mark_read' => 'marked as read',
            'mark_unread' => 'marked as unread',
            'delete' => 'deleted'
        ];

        $message = "{$count} notifications {$actionMessages[$request->action]}";

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count
            ]);
        }

        return back()->with('success', $message);
    }

    public function preferences()
    {
        $preferences = Auth::user()->notificationPreferences()
                                  ->orderBy('channel')
                                  ->orderBy('event_type')
                                  ->get()
                                  ->groupBy('channel');

        return view('notifications.preferences', compact('preferences'));
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'preferences' => 'required|array',
            'preferences.*.channel' => 'required|string',
            'preferences.*.event_type' => 'required|string',
            'preferences.*.enabled' => 'required|boolean',
        ]);

        foreach ($request->preferences as $pref) {
            \App\Models\NotificationPreference::setPreferenceForUser(
                Auth::id(),
                $pref['channel'],
                $pref['event_type'],
                $pref['enabled']
            );
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification preferences updated'
            ]);
        }

        return back()->with('success', 'Notification preferences updated successfully');
    }

    public function testNotification(Request $request)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:info,success,warning,error',
            'target' => 'required|in:self,all_users,admin_users'
        ]);

        switch ($request->target) {
            case 'self':
                $this->notificationService->sendNotification(
                    Auth::user(),
                    $request->title,
                    $request->message,
                    $request->type,
                    'system'
                );
                $message = 'Test notification sent to you';
                break;
                
            case 'all_users':
                $this->notificationService->broadcastToRole('user', $request->title, $request->message, $request->type);
                $message = 'Test notification sent to all users';
                break;
                
            case 'admin_users':
                $this->notificationService->broadcastToRole('admin', $request->title, $request->message, $request->type);
                $message = 'Test notification sent to all admin users';
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}