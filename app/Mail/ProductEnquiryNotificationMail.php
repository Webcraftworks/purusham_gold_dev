<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProductEnquiryNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Enquiry $enquiry,
    ) {
    }

    public function build(): self
    {
        return $this
            ->cc('purushamgold@gmail.com')
            ->replyTo($this->enquiry->email ?: config('mail.from.address'))
            ->subject('Product enquiry - ' . ($this->enquiry->subject ?: 'Product enquiry'))
            ->view('emails.enquiries.product-notification');
    }
}
