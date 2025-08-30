<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;
use App\Models\NotificationPreference;
use App\Models\Order;
use App\Models\ArtworkFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendOrderCreatedNotification(Order $order): void
    {
        $user = $order->user;
        
        // Send to customer
        $this->sendNotification(
            $user,
            'Order Created Successfully',
            "Your order #{$order->order_number} has been created and is being processed.",
            'success',
            'order',
            $order->id,
            Order::class
        );

        // Send to admin users
        $adminUsers = User::role(['admin', 'super-admin'])->get();
        foreach ($adminUsers as $admin) {
            $this->sendNotification(
                $admin,
                'New Order Received',
                "New order #{$order->order_number} from {$user->name} needs attention.",
                'info',
                'order',
                $order->id,
                Order::class,
                true
            );
        }
    }

    public function sendOrderStatusUpdatedNotification(Order $order, string $oldStatus): void
    {
        $statusMessages = [
            'pending' => 'Your order is pending review.',
            'confirmed' => 'Your order has been confirmed and is being prepared.',
            'in_production' => 'Your order is now in production.',
            'ready_for_pickup' => 'Your order is ready for pickup!',
            'completed' => 'Your order has been completed successfully.',
            'cancelled' => 'Your order has been cancelled.'
        ];

        $message = $statusMessages[$order->status] ?? "Your order status has been updated to {$order->status}.";
        $type = match($order->status) {
            'completed' => 'success',
            'cancelled' => 'error',
            'ready_for_pickup' => 'success',
            default => 'info'
        };

        $this->sendNotification(
            $order->user,
            'Order Status Updated',
            $message,
            $type,
            'order',
            $order->id,
            Order::class
        );
    }

    public function sendArtworkUploadedNotification(ArtworkFile $artworkFile): void
    {
        // Notify customer
        $this->sendNotification(
            $artworkFile->user,
            'Artwork Uploaded Successfully',
            "Your artwork file '{$artworkFile->original_name}' has been uploaded and is awaiting review.",
            'success',
            'artwork',
            $artworkFile->id,
            ArtworkFile::class
        );

        // Notify admin users
        $adminUsers = User::role(['admin', 'super-admin'])->get();
        foreach ($adminUsers as $admin) {
            $this->sendNotification(
                $admin,
                'New Artwork File Uploaded',
                "Customer {$artworkFile->user->name} uploaded '{$artworkFile->original_name}' for review.",
                'info',
                'artwork',
                $artworkFile->id,
                ArtworkFile::class,
                true
            );
        }
    }

    public function sendArtworkStatusUpdatedNotification(ArtworkFile $artworkFile, string $oldStatus): void
    {
        $statusMessages = [
            'approved' => 'Your artwork has been approved and is ready for production!',
            'rejected' => 'Your artwork needs revision. Please check the admin notes for details.',
            'revision_needed' => 'Your artwork needs some revisions. Please check the revision notes.',
            'pending' => 'Your artwork is pending review.'
        ];

        $message = $statusMessages[$artworkFile->status] ?? "Your artwork status has been updated.";
        $type = match($artworkFile->status) {
            'approved' => 'success',
            'rejected' => 'error',
            'revision_needed' => 'warning',
            default => 'info'
        };

        $this->sendNotification(
            $artworkFile->user,
            'Artwork Status Updated',
            $message,
            $type,
            'artwork',
            $artworkFile->id,
            ArtworkFile::class,
            $artworkFile->status === 'approved' || $artworkFile->status === 'rejected'
        );
    }

    public function sendSystemMaintenanceNotification(string $message, bool $toAllUsers = true): void
    {
        $users = $toAllUsers ? User::all() : User::role(['admin', 'super-admin'])->get();

        foreach ($users as $user) {
            $this->sendNotification(
                $user,
                'System Maintenance Notice',
                $message,
                'warning',
                'system',
                null,
                null,
                true
            );
        }
    }

    public function sendWelcomeNotification(User $user): void
    {
        $this->sendNotification(
            $user,
            'Welcome to PrintBanner!',
            'Welcome to our printing service! You can now start creating orders and uploading your artwork.',
            'success',
            'account'
        );
    }

    public function sendPaymentReceivedNotification(Order $order, float $amount): void
    {
        $this->sendNotification(
            $order->user,
            'Payment Received',
            "Payment of RM " . number_format($amount, 2) . " for order #{$order->order_number} has been received.",
            'success',
            'payment',
            $order->id,
            Order::class
        );

        // Notify admin
        $adminUsers = User::role(['admin', 'super-admin'])->get();
        foreach ($adminUsers as $admin) {
            $this->sendNotification(
                $admin,
                'Payment Received',
                "Payment of RM " . number_format($amount, 2) . " received for order #{$order->order_number}.",
                'success',
                'payment',
                $order->id,
                Order::class
            );
        }
    }

    public function sendNotification(
        User $user,
        string $title,
        string $message,
        string $type = 'info',
        string $category = 'general',
        ?int $relatedId = null,
        ?string $relatedType = null,
        bool $important = false,
        ?array $actionData = null
    ): ?UserNotification {
        try {
            // Check if user has enabled in-app notifications for this event type
            $eventType = $this->getEventTypeFromCategory($category);
            
            if (!NotificationPreference::isEnabledForUser($user->id, 'in_app', $eventType)) {
                Log::info("Notification skipped for user {$user->id} - disabled preference");
                return null;
            }

            $notification = UserNotification::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'category' => $category,
                'related_id' => $relatedId,
                'related_type' => $relatedType,
                'is_important' => $important,
                'action_data' => $actionData
            ]);

            // Trigger real-time notification event (for WebSocket/SSE)
            Event::dispatch('user.notification', [
                'user_id' => $user->id,
                'notification' => $notification->toArray()
            ]);

            Log::info("Notification sent to user {$user->id}: {$title}");

            return $notification;

        } catch (\Exception $e) {
            Log::error("Failed to send notification to user {$user->id}: " . $e->getMessage());
            return null;
        }
    }

    public function getUnreadCount(int $userId): int
    {
        return UserNotification::where('user_id', $userId)
                              ->where('is_read', false)
                              ->active()
                              ->count();
    }

    public function getRecentNotifications(int $userId, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return UserNotification::where('user_id', $userId)
                              ->active()
                              ->orderBy('is_important', 'desc')
                              ->orderBy('created_at', 'desc')
                              ->limit($limit)
                              ->get();
    }

    public function markAsRead(int $notificationId, int $userId): bool
    {
        $notification = UserNotification::where('id', $notificationId)
                                       ->where('user_id', $userId)
                                       ->first();

        if ($notification) {
            $notification->markAsRead();
            return true;
        }

        return false;
    }

    public function markAllAsRead(int $userId): int
    {
        return UserNotification::markAllAsReadForUser($userId);
    }

    public function deleteNotification(int $notificationId, int $userId): bool
    {
        $notification = UserNotification::where('id', $notificationId)
                                       ->where('user_id', $userId)
                                       ->first();

        if ($notification) {
            $notification->delete();
            return true;
        }

        return false;
    }

    public function cleanupExpiredNotifications(): int
    {
        return UserNotification::where('expires_at', '<=', now())->delete();
    }

    private function getEventTypeFromCategory(string $category): string
    {
        return match($category) {
            'order' => 'order_status_updated',
            'artwork' => 'artwork_approved',
            'payment' => 'payment_received',
            'system' => 'system_maintenance',
            'account' => 'account_update',
            default => 'general'
        };
    }

    public function broadcastToRole(string $role, string $title, string $message, string $type = 'info', string $category = 'system'): void
    {
        $users = User::role($role)->get();
        
        foreach ($users as $user) {
            $this->sendNotification(
                $user,
                $title,
                $message,
                $type,
                $category,
                null,
                null,
                true
            );
        }
    }

    public function scheduleNotification(
        User $user,
        string $title,
        string $message,
        \Carbon\Carbon $scheduledAt,
        string $type = 'info',
        string $category = 'general'
    ): void {
        // This would integrate with Laravel Queue system for scheduled notifications
        \App\Jobs\SendScheduledNotification::dispatch($user, $title, $message, $type, $category)
                                           ->delay($scheduledAt);
    }
}