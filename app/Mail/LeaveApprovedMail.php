<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeaveApprovedMail extends Mailable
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
            subject: 'Your Leave Request Has Been Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.leave_approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}