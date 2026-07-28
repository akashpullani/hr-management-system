<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeaveAppliedMail extends Mailable
{
    use SerializesModels;

    public object $leave;

    public function __construct(object $leave)
    {
        $this->leave = $leave;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Leave Request Submitted',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.leave_applied',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}