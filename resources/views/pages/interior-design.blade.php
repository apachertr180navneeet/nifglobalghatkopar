@extends('layouts.app')

@section('html_lang', 'en-IN')
@section('title', 'Interior Design Institute in Mumbai | Courses in Ghatkopar')
@section('meta_description', 'Interior design courses in Ghatkopar: certificate, diploma, B.Voc and B.Des at NIF Global. AutoCAD, 3D rendering, studio and site work. Enquire today.')
@section('meta_robots', 'index, follow')
@section('og_image', asset($spec?->banner_image ?: 'images/programmes/interior-hero-wide.jpg'))
@if(!empty($spec?->meta_keywords))
    @section('meta_keywords', $spec->meta_keywords)
@endif
@section('header_class', 'header-dark')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/interior-design.css') }}?v={{ filemtime(public_path('css/interior-design.css')) }}">
@endpush

@section('content')
@php
    $heroImage = $spec?->banner_image ?: 'images/programmes/interior-hero-wide.jpg';
    $lastUpdatedIso = '2026-12-29';
    $lastUpdatedLabel = 'December 29, 2026';
    $pageUrl = $seoPageRule?->canonical_url ?: url('/interior-design-institute-in-mumbai');
    $faqItems = [
        [
            'q' => 'Which interior designing course is best after 12th?',
            'short' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table in Section 3.',
            'a' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table above.',
        ],
        [
            'q' => 'How long is the interior design course in Ghatkopar?',
            'short' => 'From one year (Foundation Certificate) to four years (B.Des and Super Specialisation).',
            'a' => 'From one year (Foundation Certificate) to four years (B.Des and Super Specialisation).',
        ],
        [
            'q' => 'Are there site visits and live projects?',
            'short' => 'Yes. Site visits, material market tours and client studio simulations are part of the semesters.',
            'a' => 'Yes. Site visits, material market tours and client studio simulations are part of the semesters.',
        ],
    ];
    $checkPoints = [
        ['label' => 'Curriculum', 'text' => 'Current software (AutoCAD, 3ds Max, SketchUp, V-Ray) and material knowledge'],
        ['label' => 'Studio hours', 'text' => 'How much time is spent on live projects'],
        ['label' => 'Site exposure', 'text' => 'Regular site visits and material market tours'],
        ['label' => 'Faculty', 'text' => 'Teachers with industry experience'],
        ['label' => 'Recognition', 'text' => 'Documents for approvals and affiliations'],
        ['label' => 'Location', 'text' => 'Commute from your home'],
        ['label' => 'Transparency', 'text' => 'Published fees, eligibility and intake dates'],
    ];
    $placementItems = [
        [
            'title' => 'Portfolio curation',
            'icon' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 10h18"/>',
        ],
        [
            'title' => 'Résumé building',
            'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5M8 9h2"/>',
        ],
        [
            'title' => 'Mock interviews',
            'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
        [
            'title' => 'Internships at architecture firms',
            'icon' => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
        ],
        [
            'title' => 'Connections with recruiters',
            'icon' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/>',
        ],
    ];
    $recognitions = [
        [
            'title' => 'NSDC / Skill India approval',
            'text' => 'Verification details available from the admissions office.',
        ],
        [
            'title' => 'Government of Maharashtra affiliation',
            'text' => 'Affiliation reference available on request.',
        ],
        [
            'title' => 'NIF Global and London School of Trends certifications',
            'text' => 'Certificate details shared during admission counselling.',
        ],
    ];
@endphp

<div class="id-page">
    {{-- 1. Hero Banner --}}
    <section class="id-hero">
        <img class="id-hero-bg"
             src="{{ asset($heroImage) }}"
             width="1344"
             height="756"
             fetchpriority="high"
             loading="eager"
             alt="Interior design students drafting in AutoCAD at NIF Global Ghatkopar studio">
        <div class="id-wrap id-hero-inner">
            <div class="id-hero-copy">
                <h1>Interior Design Institute in Mumbai: Courses in Ghatkopar</h1>
                <p class="id-hero-line">Practical interior design training at Sanghvi Square, Ghatkopar West.</p>
                <div class="id-hero-actions">
                    <a class="id-btn-hero" href="{{ route('admission-2027') }}?course=interior">Apply now <span aria-hidden="true">&rarr;</span></a>
                </div>
            </div>
        </div>
        <div class="id-hero-curve" aria-hidden="true">
            <svg viewBox="0 0 1440 54" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 C115,44 260,52 430,52 L1440,52 L1440,54 L0,54 Z" fill="#8b0d29" opacity="0.72"/>
                <path d="M0,14 C120,48 250,52 420,52 L1440,52 L1440,54 L0,54 Z" fill="#f9f2ee"/>
            </svg>
        </div>
    </section>

    {{-- 2. Introduction (answer-first) --}}
    <section class="id-intro-band" aria-label="About Interior Design Courses">
        <div class="id-wrap">
            <p class="id-intro-copy">
                NIF Global Ghatkopar is an <strong>interior design institute in Mumbai</strong>, located at Sanghvi Square, Ghatkopar West.
                We offer interior designing courses from one-year certificates to four-year B.Des degrees.
                Each programme covers drafting, AutoCAD, 3D rendering and material study, with studio work and site visits.
            </p>
        </div>
    </section>

    {{-- 3. Courses offered --}}
    <section class="id-sec" aria-labelledby="courses-offered">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="courses-offered">Interior design courses in <em>Mumbai and Ghatkopar</em></h2>
            </div>
            <p class="id-sec-sub"><strong>Short answer:</strong> NIF Global Ghatkopar offers six interior design programmes, from a one-year Foundation Certificate to a four-year B.Des or Super Specialisation.</p>

            <div class="id-table-card">
                <div class="id-table-scroll">
                    <table class="id-table">
                        <caption>Interior design courses at NIF Global Ghatkopar</caption>
                        <thead>
                            <tr>
                                <th scope="col">Programme</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Award</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Foundation Certificate in Interior Design</td>
                                <td>1 year</td>
                                <td>Certificate</td>
                            </tr>
                            <tr>
                                <td>Advanced Certificate in Interior Design</td>
                                <td>2 years</td>
                                <td>Advanced Certificate</td>
                            </tr>
                            <tr>
                                <td>Specialisation Certificate in Interior Design</td>
                                <td>3 years</td>
                                <td>Specialisation Certificate</td>
                            </tr>
                            <tr>
                                <td>B.Voc in Interior Design</td>
                                <td>3 years</td>
                                <td>B.Voc</td>
                            </tr>
                            <tr>
                                <td>B.Des in Interior Design</td>
                                <td>4 years</td>
                                <td>B.Des</td>
                            </tr>
                            <tr>
                                <td>Super Specialisation in Interior Design</td>
                                <td>4 years (8 semesters)</td>
                                <td>Super Specialisation</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="id-table-footnote">Fees: Programme-wise fees are shared on enquiry.</p>
        </div>
    </section>

    {{-- 4. Which course is right for you --}}
    <section class="id-sec" aria-labelledby="right-course">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="right-course">Which interior design course in Ghatkopar is <em>right for you?</em></h2>
            </div>
            <p class="id-sec-sub"><strong>Short answer:</strong> Choose a B.Des or B.Voc degree for a longer academic route, or a certificate for a shorter, practical start.</p>

            <div class="id-card-grid-3">
                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/programmes/interior-hero-wide.jpg') }}"
                             width="1344"
                             height="756"
                             loading="lazy"
                             alt="Interior design desk with living room sketch, swatches, and drafting tools">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>After 12th: which interior design course should I pick?</h3>
                        <p>A Foundation Certificate or a B.Des or B.Voc degree are the main starting points. Choose a degree for a longer academic route, or a certificate for a shorter, practical start.</p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/why-choose/designer-desk.jpg') }}"
                             width="1248"
                             height="832"
                             loading="lazy"
                             style="object-position: center 22%;"
                             alt="Graduate student sketching an interior architectural plan at a bright design studio desk">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>After graduation: how can I upskill in interior design?</h3>
                        <p>An Advanced or Specialisation Certificate adds focused interior design skills without repeating a full degree.</p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/gallery/workshop-04.jpg') }}"
                             width="1024"
                             height="768"
                             loading="lazy"
                             style="object-position: center 30%;"
                             alt="Students exploring interior design models inside the NIF Global Ghatkopar studio">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>Working professionals: can I explore flexible study options?</h3>
                        <p>Speak with our admissions team at <a class="id-link" href="{{ route('contact') }}">the campus contact page</a> to review available batch timings and schedules.</p>
                    </div>
                </article>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('contact') }}">Talk to an advisor <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 5. Colleges for interior design in Mumbai: what to compare --}}
    <section class="id-sec" aria-labelledby="compare-colleges">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="compare-colleges">What should I compare when choosing <em>interior design colleges in Mumbai?</em></h2>
            </div>
            <p class="id-sec-sub"><strong>Short answer:</strong> Compare curriculum, studio hours, site exposure, faculty, recognition, location and transparency of fees and intake dates.</p>
            <p class="id-compare-lead">When comparing interior design colleges in Mumbai, check these points:</p>

            <div class="id-checklist-box">
                <ul class="id-checklist">
                    @foreach($checkPoints as $point)
                        <li>
                            <span class="id-check-ic" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span><strong>{{ $point['label'] }}:</strong> {{ $point['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 6. What you will learn --}}
    <section class="id-sec" aria-labelledby="what-you-learn">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="what-you-learn">What you will <em>learn</em></h2>
            </div>

            <div class="id-learn-strip">
                <article class="id-learn-cell">
                    <span class="id-learn-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21 21 3v18H3Z"/>
                            <path d="M11 17h6v-6"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Drafting and CAD</h3>
                        <p>Floor plans, elevations and working drawings in AutoCAD</p>
                    </div>
                </article>

                <article class="id-learn-cell">
                    <span class="id-learn-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2"/>
                            <path d="M8 21h8M12 17v4"/>
                        </svg>
                    </span>
                    <div>
                        <h3>3D visualisation and rendering</h3>
                        <p>Realistic interiors in 3ds Max, SketchUp and V-Ray</p>
                    </div>
                </article>

                <article class="id-learn-cell">
                    <span class="id-learn-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                            <polyline points="2 17 12 22 22 17"/>
                            <polyline points="2 12 12 17 22 12"/>
                        </svg>
                    </span>
                    <div>
                        <h3>Materials, colour and lighting</h3>
                        <p>Material samples, colour theory and lighting design</p>
                    </div>
                </article>
            </div>

            <p class="id-inline-links">
                See the full <a class="id-link" href="{{ route('programmes') }}">design and retail programmes</a> list,
                <span class="id-sep" aria-hidden="true">|</span>
                or read <a class="id-link" href="{{ route('why-us') }}">why students choose NIF Global</a>.
            </p>
        </div>
    </section>

    {{-- 7. Studio and site practice (<figure> + <figcaption>) --}}
    <section class="id-sec" aria-labelledby="studio-practice">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="studio-practice">Studio and <em>site practice</em></h2>
            </div>

            <div class="id-card-grid-3" style="margin-top: 12px;">
                <figure class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/gallery/workshop-05.jpg') }}"
                             width="1024"
                             height="768"
                             loading="lazy"
                             style="object-position: center 25%;"
                             alt="Interior design students presenting studio models and practical site projects at NIF Global Ghatkopar">
                    </div>
                    <figcaption class="id-practice-body">
                        <strong>Site visits</strong>
                        <p>Guided architectural and interior site visits across Mumbai</p>
                    </figcaption>
                </figure>

                <figure class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}"
                             width="1344"
                             height="756"
                             loading="lazy"
                             alt="Site visit to a material market, Mumbai — comparing wood, marble, brass, and linen samples">
                    </div>
                    <figcaption class="id-practice-body">
                        <strong>Material market tours</strong>
                        <p>Vendor and market visits to see materials in use</p>
                    </figcaption>
                </figure>

                <figure class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/contact-campus.jpg') }}"
                             width="546"
                             height="408"
                             loading="lazy"
                             style="object-position: center center;"
                             alt="NIF Global Ghatkopar campus studio reception and project briefing space">
                    </div>
                    <figcaption class="id-practice-body">
                        <strong>Client studio simulations</strong>
                        <p>Projects based on client-style briefs</p>
                    </figcaption>
                </figure>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-outline" href="{{ route('gallery') }}">View gallery <span aria-hidden="true">&rarr;</span></a>
            </div>
            <p class="id-inline-links">See studio work and projects in the <a class="id-link" href="{{ route('gallery') }}">gallery</a>.</p>
        </div>
    </section>

    {{-- 8. Campus and location --}}
    <section class="id-sec" aria-labelledby="campus-location">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="campus-location">Campus and <em>location</em></h2>
            </div>

            <div class="id-loc-block">
                <div class="id-loc-info">
                    <p>
                        Our campus is at Sanghvi Square, Ghatkopar West, Mumbai, about two minutes&rsquo; walk from Ghatkopar West Metro and the local train station.
                        For more on studying here, read our <a class="id-link" href="{{ url('/blogs/interior-design-course-in-ghatkopar') }}">guide to interior design courses in Ghatkopar</a>.
                    </p>
                    <address class="id-loc-addr">
                        <strong>NIF Global Ghatkopar</strong>, 311, 311A, 312, Sanghvi Square, 3rd floor,
                        M.G. Road, near Metro Railway Station, above HDFC Bank,
                        Ghatkopar West, Mumbai, Maharashtra 400086<br>
                        Phone: <a class="id-link" href="tel:+918433777788">+91 8433-7777-88</a> /
                        <a class="id-link" href="tel:+919326573353">+91 9326-5733-53</a><br>
                        Email: <a class="id-link" href="mailto:nifghatkopar6@gmail.com">nifghatkopar6@gmail.com</a>
                    </address>
                    <div>
                        <a class="id-btn-maroon" href="https://maps.google.com/?q=Sanghvi+Square+Ghatkopar+West+Mumbai" target="_blank" rel="noopener noreferrer">Get directions <span aria-hidden="true">&rarr;</span></a>
                    </div>
                </div>
                <div class="id-loc-map">
                    <iframe title="NIF Global Ghatkopar location map"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q=NIF%20Global%20Ghatkopar%20Mumbai&z=15&output=embed"></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Placement support --}}
    <section class="id-sec" aria-labelledby="placement-support">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="placement-support">Placement <em>support</em></h2>
            </div>

            <div class="id-placement-strip">
                @foreach($placementItems as $item)
                    <article class="id-placement-cell">
                        <span class="id-placement-ic" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                        </span>
                        <h3>{{ $item['title'] }}</h3>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fee structure (immediately after Placement support, before Recognition) --}}
    <section class="id-sec" aria-labelledby="fee-structure">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="fee-structure">Fee <em>structure</em></h2>
            </div>

            <div class="id-fee-strip">
                <div class="id-fee-cell">
                    <h3>Flexible Payment Options</h3>
                    <p>Contact admissions to confirm current payment plans and EMI options.</p>
                </div>
                <div class="id-fee-cell">
                    <h3>Personalised Guidance</h3>
                    <p>Speak with our academic counsellors for personalised guidance on fees, EMI options, and 2027 admissions.</p>
                </div>
                <div class="id-fee-cell">
                    <h3>Programme-Wise Fees</h3>
                    <p>On enquiry for your chosen course (Foundation Certificate through B.Des or Super Specialisation).</p>
                </div>
                <div class="id-fee-cta">
                    <a class="id-btn-maroon" href="{{ route('contact') }}">Enquire Now <span aria-hidden="true">&rarr;</span></a>
                    <a class="id-btn-outline" href="{{ route('admission-2027') }}">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. Recognition and certifications --}}
    <section class="id-sec" aria-labelledby="recognition-certifications">
        <div class="id-wrap">
            <div class="id-recog-row">
                <h2 id="recognition-certifications">Recognition and certifications</h2>
                <ul class="id-recog-list">
                    @foreach($recognitions as $recog)
                        <li>
                            <span class="id-check-ic" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span><strong>{{ $recog['title'] }}:</strong> {{ $recog['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 11. Eligibility, intake and admission --}}
    <section class="id-sec" aria-labelledby="eligibility-admission">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="eligibility-admission">Eligibility, intake and <em>admission</em></h2>
            </div>

            <div class="id-table-card" style="margin-top: 12px;">
                <div class="id-table-scroll">
                    <table class="id-table id-table--meta">
                        <caption>Eligibility and admission overview at NIF Global Ghatkopar</caption>
                        <thead>
                            <tr>
                                <th scope="col">Item</th>
                                <th scope="col">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Eligibility</th>
                                <td>Enquire for programme-wise minimum qualification (Class 10th/12th equivalent; graduates welcome for Advanced / Specialisation certificates)</td>
                            </tr>
                            <tr>
                                <th scope="row">Next intake</th>
                                <td>2027 admissions open &mdash; contact the Ghatkopar campus for batch start dates</td>
                            </tr>
                            <tr>
                                <th scope="row">Entrance test</th>
                                <td>On enquiry &mdash; confirm requirements with the admissions team</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="id-inline-links">Apply through our <a class="id-link" href="{{ route('admission-2027') }}">2027 admissions page</a>.</p>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('admission-2027') }}">2027 admissions <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 12. Frequently asked questions (matches FAQPage JSON-LD verbatim) --}}
    <section class="id-sec" aria-labelledby="interior-faqs">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="interior-faqs">Frequently asked <em>questions</em></h2>
            </div>

            <div class="id-faq-list">
                @foreach($faqItems as $idx => $faq)
                    <details class="fq id-faq" @if($idx === 0) open @endif>
                        <summary>
                            <h3>{{ $faq['q'] }}</h3>
                            <span class="id-faq-toggle" aria-hidden="true">+</span>
                        </summary>
                        <div class="id-faq-body">
                            <p><strong>Short answer:</strong> {{ $faq['short'] }}</p>
                            <p>
                                {{ $faq['a'] }}
                                @if($idx === 0)
                                    For a deeper comparison, read <a class="id-link" href="{{ url('/blogs/best-interior-design-course-ghatkopar-diploma-vs-degree') }}">diploma vs degree in interior design</a>.
                                @endif
                            </p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</div>

@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOrganization',
                '@id' => url('/') . '/#organization',
                'name' => 'NIF Global Ghatkopar',
                'url' => url('/'),
                'telephone' => '+91-8433-777788',
                'email' => 'nifghatkopar6@gmail.com',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Sanghvi Square, 3rd floor, M.G. Road',
                    'addressLocality' => 'Ghatkopar West',
                    'addressRegion' => 'Maharashtra',
                    'postalCode' => '400086',
                    'addressCountry' => 'IN',
                ],
                'sameAs' => [
                    'https://www.instagram.com/nifglobal.ghatkopar',
                    'https://www.facebook.com/nifdghatkopar',
                    'https://www.youtube.com/@nifghatkopar7661',
                ],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $pageUrl . '#webpage',
                'url' => $pageUrl,
                'name' => 'Interior Design Institute in Mumbai | Courses in Ghatkopar',
                'inLanguage' => 'en-IN',
                'dateModified' => $lastUpdatedIso,
                'about' => ['@id' => url('/') . '/#organization'],
            ],
            [
                '@type' => 'Course',
                'name' => 'Interior Design Courses at NIF Global Ghatkopar',
                'description' => 'Certificate, Diploma, B.Voc and B.Des interior design programmes covering AutoCAD, 3D rendering, studio work and site visits.',
                'provider' => ['@id' => url('/') . '/#organization'],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['a'],
                    ],
                ], $faqItems),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endsection
