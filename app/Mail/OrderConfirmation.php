<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public bool $forAdmin = false) {}

    public function envelope(): Envelope
    {
        $subject = $this->forAdmin
            ? 'Neue Bestellung '.$this->order->number
            : 'Bestellbestätigung '.$this->order->number;

        return new Envelope(
            subject: $subject,
            replyTo: $this->forAdmin
                ? [new Address($this->order->email, $this->order->name)]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.order-confirmation',
        );
    }
}
