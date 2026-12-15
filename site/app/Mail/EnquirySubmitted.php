<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Enquiry $enquiry,
    ) {}

    public function envelope(): Envelope
    {
        $replyTo = [];
        if (!empty($this->enquiry->email)) {
            $replyTo[] = new Address($this->enquiry->email, $this->enquiry->full_name);
        }

        return new Envelope(
            subject: "New enquiry: {$this->enquiry->course_class} - {$this->enquiry->full_name}",
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.enquiry-submitted',
        );
    }
}
