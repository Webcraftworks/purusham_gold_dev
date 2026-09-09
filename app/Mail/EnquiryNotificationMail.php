<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnquiryNotificationMail extends Mailable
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
            ->subject('New enquiry - ' . ($this->enquiry->subject ?: 'General enquiry'))
            ->view('emails.enquiries.notification');
    }
}
