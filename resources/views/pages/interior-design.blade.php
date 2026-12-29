@extends('layouts.app')

@section('html_lang', 'en-IN')
@section('title', $spec?->meta_title ?: 'Interior Design Institute in Mumbai | Courses in Ghatkopar')
@section('meta_description', $spec?->meta_description ?: 'Interior design courses in Ghatkopar: certificate, diploma, B.Voc and B.Des at NIF Global. AutoCAD, 3D rendering, studio and site work. Enquire today.')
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
    $lastUpdatedIso = '2026-12-21';
    $lastUpdatedLabel = 'December 21, 2026';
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
            'icon' => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
        ],
    ];
    $recognitions = [
        [
            'title' => 'NSDC / Skill India approval',
            'text' => 'Skill-focused design training aligned with industry standards',
        ],
        [
            'title' => 'Government of Maharashtra affiliation',
            'text' => 'Recognised academic pathway',
        ],
        [
            'title' => 'NIF Global and London School of Trends certifications',
            'text' => 'Dual industry certification across programmes',
        ],
    ];
@endphp

<div class="id-page">
    {{-- 1. Compact Editorial Hero Banner --}}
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
                <h1>{{ $spec?->main_heading ?: 'Interior Design Institute in Mumbai: Courses in Ghatkopar' }}</h1>
                <p class="id-hero-line">Practical interior design training at Sanghvi Square, Ghatkopar West.</p>
                <div class="id-hero-actions">
                    <a class="id-btn-hero" href="{{ route('contact') }}">Apply now <span aria-hidden="true">&rarr;</span></a>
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

    {{-- 2. Introduction / About Interior Design Courses --}}
    <section class="id-intro-band" aria-label="About Interior Design Courses">
        <div class="id-wrap">
            <p class="id-intro-copy">
                NIF Global Ghatkopar is an interior design institute in Mumbai, located at Sanghvi Square, Ghatkopar West.
                We offer interior designing courses from one-year certificates to four-year B.Des degrees.
                Each programme covers drafting, AutoCAD, 3D rendering and material study, with studio work and site visits.
            </p>
        </div>
    </section>

    {{-- 3. Interior Design Courses & Programme Details --}}
    <section class="id-sec" aria-labelledby="courses-offered">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="courses-offered">Interior design courses in <em>Mumbai and Ghatkopar</em></h2>
            </div>
            <p class="id-sec-sub">NIF Global Ghatkopar offers six interior design programmes, from a one-year Foundation Certificate to a four-year B.Des or Super Specialisation.</p>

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
        </div>
    </section>

    {{-- 4. Which Interior Design Course Is Right for You? --}}
    <section class="id-sec" aria-labelledby="right-course">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="right-course">Which interior design course in Ghatkopar is <em>right for you?</em></h2>
            </div>
            <p class="id-sec-sub">Choose a B.Des or B.Voc degree for a longer academic route, or a certificate for a shorter, practical start.</p>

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
        </div>
    </section>

    {{-- 5. What to Compare When Choosing Interior Design Colleges --}}
    <section class="id-sec" aria-labelledby="compare-colleges">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="compare-colleges">What should I compare when choosing <em>interior design colleges in Mumbai?</em></h2>
            </div>
            <p class="id-sec-sub"><strong>Short answer:</strong> Compare curriculum, studio hours, site exposure, faculty, recognition, location and transparency of fees and intake dates.</p>

            <div class="id-checklist-box">
                <ul class="id-checklist">
                    @foreach($checkPoints as $point)
                        <li>
                            <span class="id-check-ic" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span><strong>{{ $point['label'] }}</strong> &ndash; {{ $point['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 6. What You Will Learn --}}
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
                <a class="id-link" href="{{ route('programmes') }}">&nearr; See the full design and retail programmes</a>
                <span class="id-sep" aria-hidden="true">|</span>
                <a class="id-link" href="{{ route('why-us') }}">Why students choose NIF Global</a>
            </p>
        </div>
    </section>

    {{-- 7. Studio & Site Practice --}}
    <section class="id-sec" aria-labelledby="studio-practice">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="studio-practice">Studio and <em>site practice</em></h2>
            </div>

            <div class="id-card-grid-3" style="margin-top: 12px;">
                <article class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/gallery/workshop-05.jpg') }}"
                             width="1024"
                             height="768"
                             loading="lazy"
                             style="object-position: center 25%;"
                             alt="Interior design students presenting studio models and practical site projects at NIF Global">
                    </div>
                    <div class="id-practice-body">
                        <h3>Site visits</h3>
                        <p>Guided architectural and interior site visits across Mumbai</p>
                    </div>
                </article>

                <article class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/programmes/interior-studio-drafting.jpg') }}"
                             width="1344"
                             height="756"
                             loading="lazy"
                             alt="Hands comparing wood, marble, brass, and linen material samples over a floor plan">
                    </div>
                    <div class="id-practice-body">
                        <h3>Material market tours</h3>
                        <p>Vendor and market visits to see materials in use</p>
                    </div>
                </article>

                <article class="id-practice-card">
                    <div class="id-practice-media">
                        <img src="{{ asset('images/contact-campus.jpg') }}"
                             width="546"
                             height="408"
                             loading="lazy"
                             style="object-position: center center;"
                             alt="NIF Global Ghatkopar campus studio reception and project briefing space">
                    </div>
                    <div class="id-practice-body">
                        <h3>Client studio simulations</h3>
                        <p>Projects based on client-style briefs</p>
                    </div>
                </article>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-outline" href="{{ route('gallery') }}">View gallery <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 8. Placement Support (Single hairline-divided 5-column strip — NO Location section) --}}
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

    {{-- 9. Fee Structure (Immediately after Placement Support, before Recognition & Certifications) --}}
    <section class="id-sec" aria-labelledby="fee-structure">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="fee-structure">Fee <em>structure</em></h2>
            </div>

            <div class="id-fee-strip">
                <div class="id-fee-cell">
                    <h3>Flexible Payment Options</h3>
                    <p>Easy EMI and 0% interest plans for hassle-free learning.</p>
                </div>
                <div class="id-fee-cell">
                    <h3>Personalised Guidance</h3>
                    <p>Speak with our academic counsellors for personalised guidance on fees, EMI options, and 2027 admissions.</p>
                </div>
                <div class="id-fee-cell">
                    <h3>Programme-Wise Fees</h3>
                    <p>Shared directly on enquiry for your chosen course (Foundation Certificate through B.Des or Super Specialisation).</p>
                </div>
                <div class="id-fee-cta">
                    <a class="id-btn-maroon" href="{{ route('contact') }}">Enquire Now <span aria-hidden="true">&rarr;</span></a>
                    <a class="id-btn-outline" href="{{ route('admission-2027') }}">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. Recognition & Certifications (Reference Split Row) --}}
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

    {{-- 11. Eligibility, Intake & Admission --}}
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
                                <td>Class 10th or 12th equivalent (programme-dependent; graduates welcome for Advanced / Specialisation certificates)</td>
                            </tr>
                            <tr>
                                <th scope="row">Next intake</th>
                                <td>2027 admissions open &mdash; contact the Ghatkopar campus for batch start dates</td>
                            </tr>
                            <tr>
                                <th scope="row">Application</th>
                                <td>Apply through our <a class="id-link" href="{{ route('admission-2027') }}">2027 admissions page</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="id-updated">Last updated: <time datetime="{{ $lastUpdatedIso }}">{{ $lastUpdatedLabel }}</time></p>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('admission-2027') }}">2027 admissions <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 12. Frequently Asked Questions --}}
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
                'name' => 'NIF Global Ghatkopar',
                'url' => url('/'),
                'telephone' => $siteSettings['contact_phone_1'] ?? '+91 8433-7777-88',
                'email' => $siteSettings['contact_email'] ?? 'nifghatkopar6@gmail.com',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '311, 311A, 312, Sanghvi Square, 3rd floor, M.G. Road, Ghatkopar West',
                    'addressLocality' => 'Mumbai',
                    'addressRegion' => 'Maharashtra',
                    'postalCode' => '400086',
                    'addressCountry' => 'IN',
                ],
            ],
            [
                '@type' => 'WebPage',
                'name' => 'Interior Design Institute in Mumbai | Courses in Ghatkopar',
                'url' => $pageUrl,
                'inLanguage' => 'en-IN',
                'dateModified' => $lastUpdatedIso,
            ],
            [
                '@type' => 'Course',
                'name' => 'Interior Design Courses at NIF Global Ghatkopar',
                'description' => 'Certificate, Diploma, B.Voc and B.Des interior design programmes covering AutoCAD, 3D rendering, studio work and site visits.',
                'provider' => [
                    '@type' => 'EducationalOrganization',
                    'name' => 'NIF Global Ghatkopar',
                    'url' => url('/'),
                ],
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
