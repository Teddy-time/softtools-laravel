<?php

namespace App\Mail;

use App\Models\License;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LicenseKeyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public License $license) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Softtools AI Folders Pro license key',
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.license-key',
            text: 'emails.license-key-text',
        );
    }
}
