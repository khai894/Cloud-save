<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShopFeedbackMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public array $feedback) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Crown of Ash Merch] Phản hồi khách hàng: ' . ($this->feedback['subject'] ?? 'Hỗ trợ sản phẩm'),
            replyTo: [
                new Address(
                    (string) $this->feedback['email'],
                    (string) ($this->feedback['name'] ?: 'Khách hàng')
                ),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.shop-feedback',
        );
    }
}
