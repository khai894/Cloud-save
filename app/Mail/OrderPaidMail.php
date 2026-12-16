<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPaidMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $subtotalVnd;

    public int $shippingFeeVnd;

    public function __construct(public Order $order)
    {
        $this->afterCommit();

        $items = is_array($order->items) ? $order->items : [];
        $this->subtotalVnd = (int) collect($items)->sum(function (array $item): int {
            if (isset($item['subtotal'])) {
                return (int) $item['subtotal'];
            }

            return (int) ($item['unit_price'] ?? 0) * (int) ($item['qty'] ?? 1);
        });
        $this->shippingFeeVnd = max(0, (int) $order->total_vnd - $this->subtotalVnd);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Crown of Ash] Xác nhận thanh toán đơn hàng #{$this->order->order_code}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-paid',
        );
    }
}
