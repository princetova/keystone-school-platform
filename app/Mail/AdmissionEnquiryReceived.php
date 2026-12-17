<?php

namespace App\Mail;

use App\Models\AdmissionEnquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;

class AdmissionEnquiryReceived extends Mailable
{
    public function __construct(public AdmissionEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New admission enquiry '.$this->enquiry->reference, replyTo: [new Address($this->enquiry->email, $this->enquiry->parent_name)]);
    }

    public function headers(): Headers
    {
        return new Headers(messageId: 'enquiry.'.strtolower($this->enquiry->reference).'@keystonebritish.org');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admission-enquiry');
    }
}
