<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function __construct(
        private EmailNotificationService $emailService
    ) {
        $this->middleware(['auth', 'role:admin|super-admin']);
    }

    public function index()
    {
        $templates = $this->emailService->getEmailTemplates();
        
        $emailStats = [
            'total_users' => User::where('active', true)->count(),
            'emails_sent_today' => $this->getEmailsSentToday(),
            'emails_sent_week' => $this->getEmailsSentThisWeek(),
            'failed_emails_today' => $this->getFailedEmailsToday(),
        ];

        return view('admin.emails.index', [
            'templates' => $templates,
            'stats' => $emailStats
        ]);
    }

    public function compose()
    {
        $users = User::where('active', true)->get(['id', 'name', 'email']);
        
        return view('admin.emails.compose', [
            'users' => $users
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'send_immediately' => 'boolean'
        ]);

        try {
            $results = $this->emailService->sendBulkEmail(
                $request->recipients,
                $request->subject,
                $request->message
            );

            $message = "Email sent successfully to {$results['sent']} users.";
            if ($results['failed'] > 0) {
                $message .= " {$results['failed']} emails failed to send.";
            }

            return redirect()->route('admin.emails.index')->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Admin bulk email failed', [
                'error' => $e->getMessage(),
                'recipients' => $request->recipients,
                'subject' => $request->subject
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to send emails. Please try again.');
        }
    }

    public function preview(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        // Get a sample user for preview
        $sampleUser = User::where('active', true)->first();
        
        return view('admin.emails.preview', [
            'subject' => $request->subject,
            'message' => $request->message,
            'user' => $sampleUser
        ]);
    }

    public function maintenance()
    {
        return view('admin.emails.maintenance');
    }

    public function sendMaintenance(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time'
        ]);

        try {
            $startTime = new \DateTime($request->start_time);
            $endTime = new \DateTime($request->end_time);

            $success = $this->emailService->sendSystemMaintenance(
                $request->message,
                $startTime,
                $endTime
            );

            if ($success) {
                return redirect()->route('admin.emails.index')
                    ->with('success', 'Maintenance notification sent to all active users.');
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to send maintenance notifications.');
            }

        } catch (\Exception $e) {
            Log::error('Failed to send maintenance notification', [
                'error' => $e->getMessage(),
                'message' => $request->message
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while sending notifications.');
        }
    }

    public function settings()
    {
        $mailConfig = [
            'driver' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'encryption' => config('mail.mailers.smtp.encryption'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
        ];

        return view('admin.emails.settings', [
            'config' => $mailConfig
        ]);
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email'
        ]);

        try {
            $user = new User([
                'name' => 'Test User',
                'email' => $request->test_email
            ]);

            Mail::to($request->test_email)->send(new \App\Mail\TestEmail($user));

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Test email failed', [
                'email' => $request->test_email,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getEmailsSentToday(): int
    {
        // This would require a proper email log table in a real application
        // For now, return a mock value
        return 0;
    }

    private function getEmailsSentThisWeek(): int
    {
        // This would require a proper email log table in a real application
        // For now, return a mock value
        return 0;
    }

    private function getFailedEmailsToday(): int
    {
        // This would require a proper email log table in a real application
        // For now, return a mock value
        return 0;
    }
}