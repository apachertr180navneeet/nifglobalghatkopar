<?php

namespace App\Http\Controllers;

use App\Mail\EnquirySubmittedMail;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $source = (string) ($request->input('source') ?: 'contact');
        $isNewsletter = $source === 'blog-newsletter';

        $data = $request->validate([
            'source' => ['nullable', 'string', 'max:40'],
            'name' => [$isNewsletter ? 'nullable' : 'required', 'string', 'max:150'],
            'email' => [$isNewsletter ? 'required' : 'nullable', 'email', 'max:150'],
            'phone' => [$isNewsletter ? 'nullable' : 'required', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:150'],
            'course' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $customSubject = trim((string) ($data['subject'] ?? ''));
        $messageText = trim((string) ($data['message'] ?? ''));
        if ($customSubject !== '') {
            $messageText = $messageText !== ''
                ? "Subject: {$customSubject}\n{$messageText}"
                : "Subject: {$customSubject}";
        }

        $enquiry = Enquiry::create([
            'source' => $source,
            'name' => $data['name'] ?? ($isNewsletter ? 'Newsletter Subscriber' : 'Website Visitor'),
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? 'N/A',
            'course' => $data['course'] ?? ($isNewsletter ? 'Design Journal Newsletter' : null),
            'message' => $messageText !== '' ? $messageText : null,
            'status' => 'new',
        ]);

        $recipient = (string) config('mail.enquiry_to', 'ghatkopar.academics@gmail.com');
        try {
            Mail::to($recipient)->send(new EnquirySubmittedMail($enquiry, $customSubject ?: null));
        } catch (\Throwable $e) {
            report($e);
        }

        $successMessage = $isNewsletter
            ? 'Thank you for subscribing to The Design Journal!'
            : 'Thank you! Our admissions counsellor will contact you shortly.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
            ]);
        }

        $anchor = match ($source) {
            'home' => '#contact',
            'blog-newsletter' => '#newsletterForm',
            default => '#contactForm',
        };

        return redirect()
            ->to(url()->previous() . $anchor)
            ->with('contact_success', $successMessage);
    }
}
