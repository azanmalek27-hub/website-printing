<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailNotificationService
{
    public function sendOrderConfirmation(Order $order): bool
    {
        try {
            if ($this->shouldSendNotification($order->user, 'order_confirmed')) {
                Mail::to($order->user->email)->send(new \App\Mail\OrderConfirmation($order));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendOrderStatusUpdate(Order $order, string $oldStatus, string $newStatus): bool
    {
        try {
            if ($this->shouldSendNotification($order->user, 'order_status_changed')) {
                Mail::to($order->user->email)->send(new \App\Mail\OrderStatusUpdate($order, $oldStatus, $newStatus));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send order status update email', [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendInvoiceGenerated(Order $order): bool
    {
        try {
            if ($this->shouldSendNotification($order->user, 'invoice_generated')) {
                Mail::to($order->user->email)->send(new \App\Mail\InvoiceGenerated($order));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send invoice generated email', [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendPaymentReceived(Order $order): bool
    {
        try {
            if ($this->shouldSendNotification($order->user, 'payment_received')) {
                Mail::to($order->user->email)->send(new \App\Mail\PaymentReceived($order));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send payment received email', [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendWelcomeEmail(User $user): bool
    {
        try {
            Mail::to($user->email)->send(new \App\Mail\WelcomeUser($user));
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendPasswordResetNotification(User $user, string $token): bool
    {
        try {
            Mail::to($user->email)->send(new \App\Mail\PasswordReset($user, $token));
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendSecurityAlert(User $user, string $alertType, array $data = []): bool
    {
        try {
            if ($this->shouldSendNotification($user, 'security_alerts')) {
                Mail::to($user->email)->send(new \App\Mail\SecurityAlert($user, $alertType, $data));
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send security alert email', [
                'user_id' => $user->id,
                'alert_type' => $alertType,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendSystemMaintenance(string $message, \DateTime $startTime, \DateTime $endTime): bool
    {
        try {
            $users = User::where('active', true)->get();
            
            foreach ($users as $user) {
                if ($this->shouldSendNotification($user, 'system_maintenance')) {
                    Mail::to($user->email)->send(new \App\Mail\SystemMaintenance($message, $startTime, $endTime));
                }
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send system maintenance emails', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendBulkEmail(array $userIds, string $subject, string $message): array
    {
        $results = [
            'sent' => 0,
            'failed' => 0,
            'errors' => []
        ];

        $users = User::whereIn('id', $userIds)->where('active', true)->get();

        foreach ($users as $user) {
            try {
                Mail::to($user->email)->send(new \App\Mail\BulkNotification($subject, $message, $user));
                $results['sent']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "Failed to send to {$user->email}: " . $e->getMessage();
                
                Log::error('Failed to send bulk email', [
                    'user_id' => $user->id,
                    'subject' => $subject,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $results;
    }

    private function shouldSendNotification(User $user, string $notificationType): bool
    {
        $preference = NotificationPreference::where('user_id', $user->id)
            ->where('type', $notificationType)
            ->first();

        if ($preference) {
            return $preference->email_enabled;
        }

        // Default to true if no preference is set
        return true;
    }

    public function queueEmail(string $mailableClass, array $data, string $email): bool
    {
        try {
            Mail::to($email)->queue(new $mailableClass(...array_values($data)));
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to queue email', [
                'mailable' => $mailableClass,
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function getEmailTemplates(): array
    {
        return [
            'order_confirmation' => [
                'name' => 'Order Confirmation',
                'description' => 'Sent when an order is placed'
            ],
            'order_status_update' => [
                'name' => 'Order Status Update',
                'description' => 'Sent when order status changes'
            ],
            'invoice_generated' => [
                'name' => 'Invoice Generated',
                'description' => 'Sent when invoice is created'
            ],
            'payment_received' => [
                'name' => 'Payment Received',
                'description' => 'Sent when payment is confirmed'
            ],
            'welcome' => [
                'name' => 'Welcome Email',
                'description' => 'Sent to new users'
            ],
            'password_reset' => [
                'name' => 'Password Reset',
                'description' => 'Sent for password reset requests'
            ],
            'security_alert' => [
                'name' => 'Security Alert',
                'description' => 'Sent for security-related events'
            ],
            'system_maintenance' => [
                'name' => 'System Maintenance',
                'description' => 'Sent for maintenance notifications'
            ]
        ];
    }
}