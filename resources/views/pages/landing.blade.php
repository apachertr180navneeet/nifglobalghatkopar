<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $landing?->meta_title ?? 'Fashion & Interior Design Courses in Mumbai | NIF Global Ghatkopar' }}</title>
    <meta name="description" content="{{ $landing?->meta_description ?? 'Fashion and interior design courses in Ghatkopar, Mumbai. 1 to 4 year programmes after 10th, 12th or graduation. 0% interest EMI. 2027 admissions open.' }}">
    @if(!empty($landing?->meta_keywords))
        <meta name="keywords" content="{{ $landing->meta_keywords }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    @php
        $siteFavicon = $siteSettings['site_favicon'] ?? 'images/favicon.png';
        $siteFaviconFull = public_path($siteFavicon);
        $siteFaviconVer = file_exists($siteFaviconFull) ? '?v=' . filemtime($siteFaviconFull) : '';
        $siteLogo = $siteSettings['site_logo'] ?? 'images/nif-logo.jpg';
        $callNumber = $landing?->call_number ?? '+91 8433777788';
        $callHref = 'tel:' . preg_replace('/[^0-9+]/', '', $callNumber);
        $defaultFashionHero = asset($landing?->hero_image ?? 'images/why-choose/wu-hero-studio.jpg');
        $defaultInteriorHero = asset('images/programmes/interior-hero-wide.jpg');

        $partnerItems = !empty($landing?->partners_items) ? $landing->partners_items : [
            ['title' => 'NSDC & Govt. of Maharashtra', 'subtitle' => 'Skill India Approved & Affiliated'],
            ['title' => 'LST', 'subtitle' => 'London School of Trends'],
            ['title' => 'NYFW', 'subtitle' => 'Global Showcase'],
            ['title' => 'LFW', 'subtitle' => 'London Fashion Week'],
            ['title' => 'DFW', 'subtitle' => 'Dubai Fashion Week'],
            ['title' => 'Lakmé', 'subtitle' => 'Fashion Week'],
            ['title' => 'NIF Global', 'subtitle' => 'Academic Network'],
        ];

        $mentorItems = !empty($landing?->mentors_items) ? $landing->mentors_items : [
            ['name' => 'Ananya Panday', 'role' => 'Style Icon', 'image' => 'images/mentors/ananya-panday.jpg'],
            ['name' => 'Manish Malhotra', 'role' => 'Fashion Designer', 'image' => 'images/mentors/manish-malhotra.jpg'],
            ['name' => 'Gauri Khan', 'role' => 'Interior Designer', 'image' => 'images/mentors/gauri-khan.jpg'],
            ['name' => 'Twinkle Khanna', 'role' => 'Interior Designer', 'image' => 'images/mentors/twinkle-khanna.jpg'],
            ['name' => 'Ashley Rebello', 'role' => 'Fashion Designer', 'image' => 'images/mentors/ashley-rebello.jpg'],
            ['name' => 'Bharat Dorris', 'role' => 'Celebrity Makeup & Hair', 'image' => 'images/mentors/bharat-dorris.jpg'],
        ];

        $variants = [
            'interior' => [
                'eyebrow' => 'NIF Global Ghatkopar | Admissions open 2027',
                'h1' => 'Interior Design Course in Mumbai',
                'sub' => 'Learn AutoCAD, 3ds Max, SketchUp and V-Ray, then apply them on site visits and client-style briefs. Interior designing courses run from 1 to 4 years.',
                'points' => ['Certificate, B.Voc and B.Des options', 'Site visits and material market tours', 'EMI with 0% interest'],
                'form' => 'Get Interior Design Fees',
                'course' => 'Interior Design',
                'img' => $defaultInteriorHero,
                'order' => ['interior', 'after-10th', 'fashion'],
                'cta' => ['See interior design courses', '#interior'],
            ],
            'interior-10th' => [
                'eyebrow' => 'NIF Global Ghatkopar | After Class 10th',
                'h1' => 'Study Interior Design After 10th in Mumbai',
                'sub' => 'Looking for a diploma in interior design after 10th? Our 1 to 4 year certificate programmes accept Class 10th or equivalent.',
                'points' => ['No earlier design training needed', 'AutoCAD, 3D rendering and studio work', 'EMI with 0% interest'],
                'form' => 'Check Your Eligibility',
                'course' => 'Interior Design',
                'img' => $defaultInteriorHero,
                'order' => ['after-10th', 'interior', 'fashion'],
                'cta' => ['See options after 10th', '#after-10th'],
            ],
            'fashion' => [
                'eyebrow' => 'NIF Global Ghatkopar | Admissions open 2027',
                'h1' => 'Fashion Design Course in Mumbai',
                'sub' => 'Train in illustration, draping, garment construction and textiles. Fashion design courses run from a 1 year certificate to a 4 year B.Des.',
                'points' => ['Options after 10th, 12th and graduation', 'Sewing lab, studio work and showcases', 'EMI with 0% interest'],
                'form' => 'Get Fashion Design Fees',
                'course' => 'Fashion Design',
                'img' => $defaultFashionHero,
                'order' => ['fashion', 'interior', 'after-10th'],
                'cta' => ['See fashion design courses', '#fashion'],
            ],
            'nif' => [
                'eyebrow' => 'Admissions open 2027',
                'h1' => 'NIF Global Ghatkopar: Fashion & Interior Design Institute',
                'sub' => 'Get fees, eligibility and batch details directly from the Ghatkopar campus at Sanghvi Square, two minutes from the station.',
                'points' => ['1 to 4 year fashion and interior programmes', 'Open Monday to Saturday, 9 AM to 6 PM', 'EMI with 0% interest'],
                'form' => 'Talk to NIF Global Admissions',
                'course' => '',
                'img' => $defaultFashionHero,
                'order' => ['interior', 'after-10th', 'fashion'],
                'cta' => ['See all courses', '#courses'],
            ],
        ];

        $defaultVariant = [
            'eyebrow' => 'NIF Global Ghatkopar | Admissions open 2027',
            'h1' => 'Fashion & Interior Design Courses in Mumbai',
            'sub' => 'Study at a design institute two minutes from Ghatkopar station. Choose a 1 year certificate, a 4 year B.Des or a programme in between.',
            'points' => ['Options after 10th, 12th and graduation', 'Studio practice and live projects', 'EMI with 0% interest'],
            'form' => 'Get Fees & Course Details',
            'course' => '',
            'img' => $defaultFashionHero,
            'order' => ['interior', 'after-10th', 'fashion'],
            'cta' => ['See courses and durations', '#courses'],
        ];

        $variantKey = (string) request()->query('course', '');
        $activeVariant = $variants[$variantKey] ?? $defaultVariant;
        $sectionOrder = $activeVariant['order'];
    @endphp
    <link rel="icon" type="image/png" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">
    <link rel="apple-touch-icon" href="{{ asset($siteFavicon) }}{{ $siteFaviconVer }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body>
<header class="lp-header">
    <div class="wrap lp-header-inner">
        <a class="lp-logo" href="#top" aria-label="NIF Global Ghatkopar">
            <img src="{{ asset($siteLogo) }}" width="602" height="281" alt="NIF Global Mumbai Ghatkopar">
        </a>
        <a class="lp-call" href="{{ $callHref }}" data-track="call_header">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
            <span>{{ $callNumber }}</span>
        </a>
    </div>
</header>

<main id="top">
{{-- S1: Hero (server-rendered for ?course= ad variants + JS fallback) --}}
<section class="lp-hero">
    <img class="lp-hero-bg" id="heroImg" src="{{ $activeVariant['img'] }}" width="1344" height="756" alt="" fetchpriority="high">
    <div class="lp-hero-overlay"></div>
    <div class="wrap lp-hero-grid">
        <div class="lp-hero-copy">
            <span class="lp-eyebrow" id="vEyebrow">{{ $activeVariant['eyebrow'] }}</span>
            <h1 id="vH1">{{ $activeVariant['h1'] }}</h1>
            <p id="vSub">{{ $activeVariant['sub'] }}</p>
            <ul class="lp-points" id="vPoints">
                @foreach($activeVariant['points'] as $pt)
                    <li>{{ $pt }}</li>
                @endforeach
            </ul>
            <a class="btn" id="vCta" href="{{ $activeVariant['cta'][1] }}">{{ $activeVariant['cta'][0] }}</a>
        </div>

        <div class="lp-enquire-card" id="enquire">
            <h2 id="vFormTitle">{{ $activeVariant['form'] }}</h2>
            <p class="lp-form-sub">An admissions counsellor will call you back.</p>
            <form class="lp-enquire-form" id="lpEnquireForm">
                @include('partials.bot-guard', ['part' => 'fields'])
                <div class="lp-field">
                    <input id="f-name" type="text" name="name" placeholder="Name" aria-label="Name" autocomplete="name" required>
                </div>
                <div class="lp-field lp-phone-field">
                    <span class="lp-phone-prefix" aria-hidden="true">+91</span>
                    <input id="f-phone" type="tel" name="phone" placeholder="10 digit mobile number" aria-label="Phone" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" title="Enter a 10 digit mobile number" required>
                </div>
                <div class="lp-field">
                    <input id="f-email" type="email" name="email" placeholder="Email" aria-label="Email" autocomplete="email" required>
                </div>
                <div class="lp-field">
                    <select id="f-course" name="course" aria-label="Select course" required>
                        <option value="" @selected($activeVariant['course'] === '') disabled>Select Course</option>
                        <option value="Fashion Design" @selected($activeVariant['course'] === 'Fashion Design')>Fashion Design</option>
                        <option value="Interior Design" @selected($activeVariant['course'] === 'Interior Design')>Interior Design</option>
                        <option value="School of Beauty">School of Beauty</option>
                        <option value="Design & Retail Management">Design &amp; Retail Management</option>
                        <option value="B.Des / B.Voc / M.Voc / BBA">B.Des / B.Voc / M.Voc / BBA</option>
                    </select>
                </div>
                @include('partials.bot-guard', ['part' => 'widget', 'turnstileTheme' => 'dark', 'turnstileAlign' => 'center'])
                <button type="submit" class="btn">Get Fees &amp; Details</button>
                <p class="lp-form-msg" id="lpFormMsg" role="status" hidden></p>
                <p class="lp-consent">By submitting, you agree to be contacted by NIF Global Ghatkopar. <a href="{{ route('contact') }}">Privacy Policy</a></p>
            </form>
        </div>
    </div>
</section>

{{-- S2: Highlights (6 concise items directly under hero) --}}
<section class="lp-highlights" aria-label="Highlights">
    <div class="wrap lp-hl-grid">
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/></svg>
            <span>Govt.-Recognised Programs</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
            <span>1 to 4 Year Programmes</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>
            <span>Studio Practice &amp; Live Projects</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>
            <span>100% Placement Assistance</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>
            <span>Easy EMI with 0% Interest</span>
        </div>
        <div class="lp-hl-item">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
            <span>2 Min Walk from Ghatkopar Metro &amp; Station</span>
        </div>
    </div>
</section>

{{-- S3–S5: Course Sections (ordered dynamically by ?course= variant) --}}
<div id="courses">
    @foreach($sectionOrder as $idx => $secId)
        @php($isWhite = $idx !== 1)
        @if($secId === 'interior')
            <section class="lp-sec {{ $isWhite ? 'white' : '' }}" id="interior">
                <div class="wrap lp-course">
                    <div>
                        <figure>
                            <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}" width="1344" height="756" loading="lazy" alt="Drafting an interior floor plan beside wood, marble and fabric samples">
                        </figure>
                        <ul class="lp-learn">
                            <li><b>Drafting and CAD</b><span>Floor plans, elevations and working drawings in AutoCAD.</span></li>
                            <li><b>3D visualisation</b><span>Rendered interiors in 3ds Max, SketchUp and V-Ray.</span></li>
                            <li><b>Materials, colour and lighting</b><span>Material samples, colour theory and lighting design.</span></li>
                            <li><b>Site practice</b><span>Site visits across Mumbai, material market tours and client-style briefs.</span></li>
                        </ul>
                    </div>
                    <div>
                        <span class="lp-sec-tag">Interior Design</span>
                        <h2>Interior Design Course in Mumbai</h2>
                        <p class="lp-lead">Our interior designing courses in Ghatkopar cover drafting, AutoCAD, 3D rendering and material study. You learn in the studio and on site visits, and build a portfolio as you go.</p>
                        <div class="lp-tbl-wrap">
                        <table class="lp-tbl">
                            <thead>
                                <tr>
                                    <th scope="col">Interior design programme</th>
                                    <th scope="col">Duration</th>
                                    <th scope="col">Eligibility</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Foundation Certificate</td><td>1 year</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Advanced Certificate</td><td>2 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Specialisation Certificate</td><td>3 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Super Specialisation</td><td>4 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>B.Voc in Interior Design</td><td>3 years</td><td>Class 12th or equivalent</td></tr>
                                <tr><td>B.Des in Interior Design</td><td>4 years</td><td>Class 12th or equivalent</td></tr>
                            </tbody>
                        </table>
                        </div>
                        <a class="btn" href="#enquire" data-course="Interior Design">Get interior design fees</a>
                    </div>
                </div>
            </section>
        @elseif($secId === 'after-10th')
            <section class="lp-sec {{ $isWhite ? 'white' : '' }}" id="after-10th">
                <div class="wrap">
                    <span class="lp-sec-tag">Eligibility</span>
                    <h2>Diploma in Interior Design After 10th: Can You Join?</h2>
                    <p class="lp-lead">Yes, you can start interior design after 10th. If you were searching for a diploma, our certificate programmes are the route open to you once you clear Class 10th. No earlier design training is needed.</p>
                    <div class="lp-route">
                        <article>
                            <h3>After Class 10th</h3>
                            <p>Start with the 1 year Foundation Certificate, or choose a 2, 3 or 4 year certificate programme in interior or fashion design.</p>
                            <a href="#enquire">Check options after 10th &rarr;</a>
                        </article>
                        <article>
                            <h3>After Class 12th</h3>
                            <p>Take a 3 year B.Voc or 4 year B.Des for a degree. A Foundation Certificate gives you a shorter, practical start.</p>
                            <a href="#enquire">Check options after 12th &rarr;</a>
                        </article>
                        <article>
                            <h3>After graduation or while working</h3>
                            <p>An Advanced or Specialisation Certificate adds design skills without repeating a full degree. Ask us about current batch timings.</p>
                            <a href="#enquire">Ask about batch timings &rarr;</a>
                        </article>
                    </div>
                </div>
            </section>
        @elseif($secId === 'fashion')
            <section class="lp-sec {{ $isWhite ? 'white' : '' }}" id="fashion">
                <div class="wrap lp-course">
                    <div>
                        <figure>
                            <img src="{{ asset('images/programmes/cert-3yr-sewing.jpg') }}" width="1344" height="756" loading="lazy" alt="Stitching maroon satin on a sewing machine">
                        </figure>
                        <ul class="lp-learn">
                            <li><b>Design and illustration</b><span>Concept sketches, colour stories and portfolio plates.</span></li>
                            <li><b>Draping and construction</b><span>Garment assembly, finishing and sewing lab practice.</span></li>
                            <li><b>Textiles and embroidery</b><span>Fabric study, surface ornamentation and couture craft.</span></li>
                            <li><b>Student collections</b><span>Garments made in the studio and shown at student showcases.</span></li>
                        </ul>
                    </div>
                    <div>
                        <span class="lp-sec-tag">Fashion Design</span>
                        <h2>Fashion Design Course in Mumbai</h2>
                        <p class="lp-lead">Comparing fashion designing colleges in Mumbai? Our fashion design courses run from a 1 year certificate to a 4 year B.Des, and every programme covers design development, textiles and garment construction.</p>
                        <div class="lp-tbl-wrap">
                        <table class="lp-tbl">
                            <thead>
                                <tr>
                                    <th scope="col">Fashion design programme</th>
                                    <th scope="col">Duration</th>
                                    <th scope="col">Eligibility</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Foundation Certificate</td><td>1 year</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Advanced Certificate</td><td>2 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Specialisation Certificate</td><td>3 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>Super Specialisation</td><td>4 years</td><td>Class 10th or equivalent</td></tr>
                                <tr><td>B.Voc in Fashion Design</td><td>3 years</td><td>Class 12th or equivalent</td></tr>
                                <tr><td>B.Des in Fashion Design</td><td>4 years</td><td>Class 12th or equivalent</td></tr>
                            </tbody>
                        </table>
                        </div>
                        <a class="btn" href="#enquire" data-course="Fashion Design">Get fashion design fees</a>
                        <p class="lp-also"><b>Also open for 2027:</b> M.Voc (2 years), BBA in Design Management (3 years), BBA in Retail Management (3 years) and School of Beauty.</p>
                    </div>
                </div>
            </section>
        @endif
    @endforeach
</div>

{{-- S6: Fees & Placement Assistance --}}
<section class="lp-sec" id="fees">
    <div class="wrap lp-support">
        <div>
            <h2>Fees and EMI</h2>
            <p class="lp-lead">Fees depend on the programme and duration you choose.</p>
            <ul>
                <li><b>Programme-wise fees</b> shared by our admissions team when you enquire</li>
                <li><b>EMI</b> with 0% interest</li>
                <li><b>Counselling</b> on course choice, intake and payment plan</li>
            </ul>
            <a class="btn" href="#enquire">Get the fee details</a>
        </div>
        <div>
            <h2>Placement Assistance</h2>
            <p class="lp-lead">Support starts with your portfolio and continues through to recruiter introductions.</p>
            <ul>
                <li>Portfolio curation and résumé building</li>
                <li>Mock interviews</li>
                <li>Live internships</li>
                <li>Direct connections with recruiters</li>
            </ul>
        </div>
    </div>
</section>

{{-- S7: Mentors (with real photos from admin/defaults) --}}
<section class="lp-mentors">
    <div class="wrap lp-mentors-grid">
        <div>
            <span class="lp-sec-tag">{{ $landing?->mentors_eyebrow ?? 'Our Celebrity Mentors' }}</span>
            <h2>{!! $landing?->mentors_heading ?? 'Learn from Industry Experts' !!}</h2>
            <p class="lp-lead">{{ $landing?->mentors_subtitle ?? 'Mentors from fashion, interiors, styling and beauty bring working experience to NIF Global students.' }}</p>
        </div>
        <div class="lp-mentor-cards">
            @foreach($mentorItems as $mentor)
                <article class="lp-mentor-card">
                    <img src="{{ asset($mentor['image'] ?? 'images/mentors/ananya-panday.jpg') }}" loading="lazy" alt="{{ $mentor['name'] ?? 'Mentor' }}">
                    <div class="lp-mentor-cap">
                        <strong>{{ $mentor['name'] ?? '' }}</strong>
                        <span>{{ trim((string) ($mentor['role'] ?? ''), '() ') }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- S8: Partners --}}
<section class="partners-sec">
    <div class="wrap">
        <div class="partners-head">
            <h3>{{ $landing?->partners_heading ?? 'Our Partners & Associations' }}</h3>
        </div>
        <div class="partners-grid">
            @foreach($partnerItems as $partner)
                <div class="partner-pill">
                    <b>{{ $partner['title'] ?? '' }}</b>
                    @if(!empty($partner['subtitle']))
                        <small>{{ $partner['subtitle'] }}</small>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- S9: Campus + Student Work --}}
<section class="lp-sec white" id="campus">
    <div class="wrap">
        <span class="lp-sec-tag">NIF Global Ghatkopar</span>
        <h2>A Design Institute in Mumbai, Two Minutes from Ghatkopar Station</h2>
        <p class="lp-lead">Visit the studio, see student work and speak to the admissions team before you decide.</p>
        <div class="lp-gal">
            <img src="{{ asset('images/gallery/gallery-07.jpg') }}" loading="lazy" alt="Couture gown display, student creation at NIF Global Ghatkopar">
            <img src="{{ asset('images/gallery/gallery-04.jpg') }}" loading="lazy" alt="Designers and models at a NIF Global Ghatkopar campus showcase">
            <img src="{{ asset('images/gallery/workshop-03.jpg') }}" loading="lazy" alt="Handmade decor model from a NIF Global Ghatkopar design workshop">
        </div>
        <div class="lp-visit">
            <div>
                <h3>Address</h3>
                <p>311, 311A, 312, Sanghvi Square, 3rd floor, M.G. Road, above HDFC Bank, Ghatkopar West, Mumbai 400086</p>
                <a href="https://maps.google.com/?q=Sanghvi+Square+Ghatkopar+West+Mumbai" target="_blank" rel="noopener noreferrer" data-track="directions">Get directions &rarr;</a>
            </div>
            <div>
                <h3>Getting here</h3>
                <p>About two minutes on foot from Ghatkopar West Metro and the local train station.</p>
            </div>
            <div>
                <h3>Hours</h3>
                <p>Monday to Saturday, 9:00 AM to 6:00 PM</p>
                <a href="#enquire">Book a campus visit &rarr;</a>
            </div>
        </div>
    </div>
</section>

{{-- S10: FAQ --}}
<section class="lp-sec" id="faq">
    <div class="wrap lp-faq">
        <div>
            <h2>Questions Students Ask</h2>
            <p class="lp-lead">Need an answer for your own case? Call <a href="{{ $callHref }}" data-track="call_faq" style="color:var(--red);font-weight:600;white-space:nowrap">{{ $callNumber }}</a>.</p>
        </div>
        <div>
            <details open>
                <summary>Can I do a diploma in interior design after 10th?</summary>
                <p>You can start studying interior design after 10th. Our certificate programmes, from the 1 year Foundation Certificate upwards, accept Class 10th or equivalent. The B.Voc and B.Des degrees are for students who have cleared Class 12th.</p>
            </details>
            <details>
                <summary>How long are the interior design courses?</summary>
                <p>From 1 year for the Foundation Certificate to 4 years for the B.Des and Super Specialisation. The B.Voc takes 3 years.</p>
            </details>
            <details>
                <summary>Which fashion design course should I choose after 12th?</summary>
                <p>Choose a B.Des (4 years) or B.Voc (3 years) if you want a degree. Choose a Foundation Certificate if you want a shorter, practical start.</p>
            </details>
            <details>
                <summary>What are the course fees? Is EMI available?</summary>
                <p>Fees vary by programme and duration. Share your details in the form and the admissions team will send the fee for your course. EMI with 0% interest is available.</p>
            </details>
            <details>
                <summary>Is NIF Global Ghatkopar the same as NIFT?</summary>
                <p>No. NIF Global Ghatkopar is a private design institute. NIFT is a separate government institute with its own national entrance exam, and the two are not affiliated.</p>
            </details>
            <details>
                <summary>Where is NIF Global in Ghatkopar?</summary>
                <p>On the 3rd floor of Sanghvi Square, M.G. Road, Ghatkopar West, about two minutes on foot from the metro and local train station.</p>
            </details>
        </div>
    </div>
</section>

{{-- S11: Final CTA --}}
<section class="lp-final">
    <div class="wrap">
        <div>
            <h2>Admissions Open for 2027</h2>
            <p>Get fees, eligibility and batch dates for your course.</p>
        </div>
        <div class="lp-final-act">
            <a class="btn light" href="#enquire">Get Fees &amp; Details</a>
            <a class="btn line" href="{{ $callHref }}" data-track="call_final">Call {{ $callNumber }}</a>
        </div>
    </div>
</section>
</main>

<footer class="lp-footer">
    <div class="wrap lp-footer-inner">
        <a href="{{ route('home') }}" aria-label="NIF Global Ghatkopar">
            <img src="{{ asset($siteLogo) }}" loading="lazy" alt="NIF Global Mumbai Ghatkopar">
        </a>
        <p>NIF Global Ghatkopar, Sanghvi Square, Ghatkopar West, Mumbai 400086</p>
        <nav class="lp-footer-links" aria-label="Legal">
            <a href="{{ route('contact') }}">Privacy Policy</a>
            <a href="{{ route('contact') }}">Disclaimer</a>
            <a href="{{ route('contact') }}">Terms of Use</a>
        </nav>
    </div>
</footer>

<div class="lp-sticky off" id="sticky">
    <a class="btn line" href="{{ $callHref }}" data-track="call_sticky">Call Now</a>
    <a class="btn" href="#enquire">Get Fees &amp; Details</a>
</div>

<script>
(function () {
    const $ = id => document.getElementById(id);
    const endpoint = @json(route('enquiries.store'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const params = new URLSearchParams(location.search);
    const variant = @json($variantKey) || params.get('course') || '';

    // Preselect course and focus form when clicking any "Get fees" / "#enquire" link.
    document.addEventListener('click', function (e) {
        const a = e.target.closest('a');
        if (!a) return;
        if (a.dataset.track) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({ event: a.dataset.track });
        }
        if (a.getAttribute('href') === '#enquire') {
            e.preventDefault();
            if (a.dataset.course && $('f-course')) {
                $('f-course').value = a.dataset.course;
            }
            const card = $('enquire');
            if (card) {
                card.scrollIntoView({ block: 'center', behavior: 'smooth' });
            }
            const nameInput = $('f-name');
            if (nameInput) {
                nameInput.focus({ preventScroll: true });
            }
        }
    });

    // Hide sticky mobile bar while the enquiry form is on screen.
    const sticky = $('sticky');
    const enquireCard = $('enquire');
    if (sticky && enquireCard && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            sticky.classList.toggle('off', entries[0].isIntersecting);
        }).observe(enquireCard);
    }

    // Submit enquiry via AJAX to the existing /enquiries endpoint with optional ad attribution.
    const TRACK_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid'];
    const form = $('lpEnquireForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const msg = $('lpFormMsg');
            const show = function (text, isErr) {
                if (!msg) return;
                msg.textContent = text;
                msg.classList.toggle('err', !!isErr);
                msg.hidden = false;
            };

            if (btn) btn.disabled = true;
            const turnstileField = form.querySelector('[name="cf-turnstile-response"]');
            const payload = {
                source: 'landing',
                lp_variant: variant || 'default',
                website_url: form.elements.website_url?.value || '',
                form_loaded_at: form.elements.form_loaded_at?.value || '',
                'cf-turnstile-response': turnstileField ? turnstileField.value : '',
                name: form.elements.name?.value || '',
                email: form.elements.email?.value || '',
                phone: form.elements.phone?.value || '',
                course: form.elements.course?.value || ''
            };
            for (const k of TRACK_KEYS) {
                if (params.get(k)) payload[k] = params.get(k);
            }

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Please check your details and try again.');
                }
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                    event: 'generate_lead',
                    course: payload.course,
                    lp_variant: payload.lp_variant
                });
                show(data.message || 'Thank you. Our admissions counsellor will contact you shortly.', false);
                form.reset();
            } catch (err) {
                show(err.message || 'Please check your details and try again.', true);
            } finally {
                if (window.turnstile && typeof window.turnstile.reset === 'function') {
                    window.turnstile.reset();
                }
                if (btn) btn.disabled = false;
            }
        });
    }
})();
</script>
</body>
</html>
