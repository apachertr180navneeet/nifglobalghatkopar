{{-- Layered anti-bot fields: honeypot + encrypted load timestamp + optional Cloudflare Turnstile --}}
@php
    $turnstileSiteKey = (string) config('services.turnstile.site_key', '');
    $turnstileSecret = (string) config('services.turnstile.secret_key', '');
    $turnstileEnabled = $turnstileSiteKey !== '' && $turnstileSecret !== '';
    $botGuardTimestamp = encrypt(now()->getTimestamp());
@endphp
<div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;pointer-events:none;" aria-hidden="true">
    <label>Leave this field empty
        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
    </label>
</div>
<input type="hidden" name="form_loaded_at" value="{{ $botGuardTimestamp }}">
@if ($turnstileEnabled)
    <div class="cf-turnstile-wrap" style="grid-column:1 / -1;display:flex;justify-content:center;margin:4px 0;">
        <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="{{ $turnstileTheme ?? 'auto' }}"></div>
    </div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
