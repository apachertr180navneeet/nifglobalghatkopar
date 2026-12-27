<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquirySubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $formTitle;

    public function __construct(
        public Enquiry $enquiry,
        public ?string $customSubject = null,
    ) {
        $this->formTitle = self::resolveFormTitle($enquiry->source);
    }

    public static function resolveFormTitle(?string $source): string
    {
        return match ($source) {
            'home' => 'Home Page Enquiry Form',
            'contact' => 'Contact Us Page Form',
            'landing' => 'Landing Page Enquiry Form',
            'landing-popup' => 'Landing Page Popup Form',
            'blog-newsletter' => 'Blog Newsletter Subscription Form',
            default => ucfirst(str_replace(['-', '_'], ' ', (string) ($source ?: 'Website'))) . ' Form',
        };
    }

    public function envelope(): Envelope
    {
        $subject = "New Enquiry from {$this->formTitle} – {$this->enquiry->name}";
        if (! empty($this->customSubject)) {
            $subject .= " ({$this->customSubject})";
        }

        return new Envelope(
            subject: $subject,
            replyTo: ! empty($this->enquiry->email) ? [$this->enquiry->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enquiry-submitted',
        );
    }
}
