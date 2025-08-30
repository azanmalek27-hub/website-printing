<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SecurityAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User $user,
        public string $alertType,
        public array $data = []
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjects = [
            'failed_login' => 'Security Alert: Failed Login Attempt',
            'account_locked' => 'Security Alert: Account Locked',
            'password_changed' => 'Security Alert: Password Changed',
            'suspicious_activity' => 'Security Alert: Suspicious Activity Detected',
            'two_factor_enabled' => 'Security Alert: Two-Factor Authentication Enabled',
            'two_factor_disabled' => 'Security Alert: Two-Factor Authentication Disabled',
        ];

        return new Envelope(
            subject: $subjects[$this->alertType] ?? 'Security Alert',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.security-alert',
            with: [
                'user' => $this->user,
                'alertType' => $this->alertType,
                'data' => $this->data,
                'timestamp' => now(),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}