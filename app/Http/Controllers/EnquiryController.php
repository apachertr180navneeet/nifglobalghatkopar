<?php

namespace App\Http\Controllers;

use App\Mail\EnquirySubmittedMail;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    private const ALLOWED_SOURCES = [
        'home',
        'contact',
        'landing',
        'landing-popup',
        'blog-newsletter',
    ];

    private const MIN_SUBMIT_SECONDS = 3;

    private const MAX_FORM_AGE_SECONDS = 86400;

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $source = (string) ($request->input('source') ?: 'contact');
        if (! in_array($source, self::ALLOWED_SOURCES, true)) {
            $source = 'contact';
        }
        $isNewsletter = $source === 'blog-newsletter';
        $successMessage = $isNewsletter
            ? 'Thank you for subscribing to The Design Journal!'
            : 'Thank you! Our admissions counsellor will contact you shortly.';

        // 1. Silent Honeypot trap: real users never fill this hidden field.
        if (filled($request->input('website_url'))) {
            Log::info('Blocked enquiry bot (honeypot)', [
                'ip' => $request->ip(),
                'source' => $source,
            ]);

            return $this->respondSuccess($request, $source, $successMessage);
        }

        // 2. Encrypted load-timestamp trap: blocks instant/automated submits & missing tokens.
        $loadedAtRaw = (string) $request->input('form_loaded_at', '');
        if ($loadedAtRaw !== '') {
            try {
                $loadedAt = (int) Crypt::decrypt($loadedAtRaw);
                $elapsed = now()->getTimestamp() - $loadedAt;
                if ($elapsed < self::MIN_SUBMIT_SECONDS || $elapsed > self::MAX_FORM_AGE_SECONDS) {
                    Log::info('Blocked enquiry bot (timing)', [
                        'ip' => $request->ip(),
                        'source' => $source,
                        'elapsed' => $elapsed,
                    ]);

                    return $this->respondSuccess($request, $source, $successMessage);
                }
            } catch (\Throwable) {
                Log::info('Blocked enquiry bot (invalid timestamp)', [
                    'ip' => $request->ip(),
                    'source' => $source,
                ]);

                return $this->respondSuccess($request, $source, $successMessage);
            }
        } else {
            Log::info('Blocked enquiry bot (missing timestamp)', [
                'ip' => $request->ip(),
                'source' => $source,
            ]);

            return $this->respondSuccess($request, $source, $successMessage);
        }

        // 3. Optional Cloudflare Turnstile verification (active automatically when keys are set in .env).
        if (! $this->verifyTurnstile($request)) {
            $errorMsg = 'Security verification failed. Please try again.';

            return $this->respondError($request, $source, $errorMsg);
        }

        // 4. Strict validation.
        $data = $request->validate([
            'source' => ['nullable', 'string', Rule::in(self::ALLOWED_SOURCES)],
            'name' => [$isNewsletter ? 'nullable' : 'required', 'string', 'min:2', 'max:120'],
            'email' => [$isNewsletter ? 'required' : 'nullable', 'email:rfc', 'max:150'],
            'phone' => [$isNewsletter ? 'nullable' : 'required', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:150'],
            'course' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        // 5. Normalize & validate Indian mobile number on enquiry forms.
        $phone = 'N/A';
        if (! $isNewsletter) {
            $normalized = $this->normalizeIndianPhone((string) ($data['phone'] ?? ''));
            if ($normalized === null) {
                return $this->respondError(
                    $request,
                    $source,
                    'Please enter a valid 10-digit Indian mobile number.',
                    'phone',
                );
            }
            $phone = $normalized;
        }

        $name = trim((string) ($data['name'] ?? ($isNewsletter ? 'Newsletter Subscriber' : 'Website Visitor')));
        $email = isset($data['email']) ? strtolower(trim((string) $data['email'])) : null;
        $customSubject = trim((string) ($data['subject'] ?? ''));
        $messageText = trim((string) ($data['message'] ?? ''));

        // 6. Content spam heuristic check (URLs, HTML tags, typical spam keywords).
        if ($this->looksLikeSpam($name, $customSubject, $messageText)) {
            Log::info('Blocked enquiry bot (spam content)', [
                'ip' => $request->ip(),
                'source' => $source,
                'email' => $email,
            ]);

            return $this->respondSuccess($request, $source, $successMessage);
        }

        // 7. Duplicate submission guard (same phone/email within 15 minutes).
        $recentDuplicate = Enquiry::query()
            ->where('created_at', '>=', now()->subMinutes(15))
            ->where(function ($query) use ($isNewsletter, $phone, $email): void {
                if ($isNewsletter && $email) {
                    $query->where('source', 'blog-newsletter')->where('email', $email);
                } else {
                    $query->where('phone', $phone);
                    if ($email) {
                        $query->orWhere(function ($q) use ($email): void {
                            $q->where('source', '!=', 'blog-newsletter')->where('email', $email);
                        });
                    }
                }
            })
            ->exists();

        if ($recentDuplicate) {
            return $this->respondSuccess($request, $source, $successMessage);
        }

        if ($customSubject !== '') {
            $messageText = $messageText !== ''
                ? "Subject: {$customSubject}\n{$messageText}"
                : "Subject: {$customSubject}";
        }

        $enquiry = Enquiry::create([
            'source' => $source,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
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

        return $this->respondSuccess($request, $source, $successMessage);
    }

    private function normalizeIndianPhone(string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        if (! preg_match('/^[6-9][0-9]{9}$/', $digits)) {
            return null;
        }

        // Reject trivial fake numbers like 9999999999, 8888888888, 9876543210, 6789012345.
        if (preg_match('/^(\d)\1{9}$/', $digits) || in_array($digits, ['9876543210', '9876543211', '6789012345'], true)) {
            return null;
        }

        return $digits;
    }

    private function looksLikeSpam(string $name, string $subject, string $message): bool
    {
        $combined = strtolower($name . ' ' . $subject . ' ' . $message);

        // Links/domains inside name or subject are almost always bots.
        if (preg_match('/(https?:\/\/|www\.|<a\b|\[url=)/i', $name . ' ' . $subject)) {
            return true;
        }

        // HTML tags or BBCode links anywhere.
        if (preg_match('/(<a\b|<script\b|<iframe\b|\[url=|\[link=)/i', $combined)) {
            return true;
        }

        // Multiple URLs inside a short student enquiry message.
        if (preg_match_all('/https?:\/\/|www\./i', $message) >= 2) {
            return true;
        }

        $spamTerms = [
            'viagra', 'cialis', 'casino', 'crypto', 'bitcoin', 'forex',
            'backlink', 'seo service', 'guest post', 'rank #1', 'first page of google',
            't.me/', 'telegram', 'whatsapp.com/channel', 'bit.ly/', 'tinyurl.com/',
            'buy followers', 'loan approval', 'adult dating', 'porn',
        ];

        foreach ($spamTerms as $term) {
            if (str_contains($combined, $term)) {
                return true;
            }
        }

        return false;
    }

    private function verifyTurnstile(Request $request): bool
    {
        $siteKey = (string) config('services.turnstile.site_key', '');
        $secretKey = (string) config('services.turnstile.secret_key', '');
        if ($siteKey === '' || $secretKey === '') {
            return true;
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretKey,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

            return (bool) ($response->json('success') ?? false);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    private function respondSuccess(Request $request, string $source, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ]);
        }

        $anchor = match ($source) {
            'home' => '#contact',
            'blog-newsletter' => '#newsletterForm',
            default => '#contactForm',
        };

        return redirect()
            ->to(url()->previous() . $anchor)
            ->with('contact_success', $message);
    }

    private function respondError(Request $request, string $source, string $message, string $field = 'form'): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $message,
                'errors' => [$field => [$message]],
            ], 422);
        }

        $anchor = match ($source) {
            'home' => '#contact',
            'blog-newsletter' => '#newsletterForm',
            default => '#contactForm',
        };

        return redirect()
            ->to(url()->previous() . $anchor)
            ->withInput($request->except(['website_url', 'form_loaded_at']))
            ->withErrors([$field => $message]);
    }
}
