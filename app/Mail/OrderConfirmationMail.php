<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public ?string $accountPassword = null,
    ) {
        $this->order->loadMissing(['items', 'payment']);
    }

    public function build(): self
    {
        return $this
            ->bcc('purushamgold@gmail.com')
            ->subject('Order confirmed - ' . $this->order->order_number)
            ->view('emails.orders.confirmation')
            ->with([
                'order' => $this->order,
                'accountPassword' => $this->accountPassword,
            ]);
    }
}
