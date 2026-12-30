{{-- Layered anti-bot fields: honeypot + encrypted load timestamp + optional Cloudflare Turnstile --}}
@php
    $botGuardPart = $part ?? 'both';
    $turnstileSiteKey = (string) config('services.turnstile.site_key', '');
    $turnstileSecret = (string) config('services.turnstile.secret_key', '');
    $turnstileEnabled = $turnstileSiteKey !== '' && $turnstileSecret !== '';
    $turnstileAlign = $turnstileAlign ?? 'flex-start';
    $botGuardTimestamp = encrypt(now()->getTimestamp());
@endphp

@if ($botGuardPart === 'both' || $botGuardPart === 'fields')
    <div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;pointer-events:none;" aria-hidden="true">
        <label>Leave this field empty
            <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
        </label>
    </div>
    <input type="hidden" name="form_loaded_at" value="{{ $botGuardTimestamp }}">
@endif

@if ($turnstileEnabled && ($botGuardPart === 'both' || $botGuardPart === 'widget'))
    @php($turnstileInline = (bool) ($turnstileInline ?? false))
    <div class="cf-turnstile-wrap" style="{{ $turnstileInline ? 'display:flex;align-items:center;flex:0 0 auto;' : 'grid-column:1 / -1;width:100%;display:flex;justify-content:' . $turnstileAlign . ';margin:4px 0;' }}">
        <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="{{ $turnstileTheme ?? 'light' }}"></div>
    </div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
