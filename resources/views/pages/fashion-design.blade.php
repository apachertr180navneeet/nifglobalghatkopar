@extends('layouts.app')

@section('html_lang', 'en-IN')
@section('title', $spec?->meta_title ?: 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar')
@section('meta_description', $spec?->meta_description ?: 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Fashion Design courses with celebrity mentorship.')
@section('meta_robots', 'index, follow')
@section('og_image', asset('images/why-choose/wu-hero-studio.jpg'))
@if(!empty($spec?->meta_keywords))
    @section('meta_keywords', $spec->meta_keywords)
@endif
@section('header_class', 'header-dark')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/interior-design.css') }}?v={{ filemtime(public_path('css/interior-design.css')) }}">
<link rel="stylesheet" href="{{ asset('css/fashion-design.css') }}?v={{ filemtime(public_path('css/fashion-design.css')) }}">
@endpush

@section('content')
@php
    $heroImage = 'images/why-choose/wu-hero-studio.jpg';
    $pageUrl = $seoPageRule?->canonical_url ?: url('/best-fashion-design-institute-in-mumbai');

    $defaultFaqs = [
        [
            'q' => 'What kind of fashion events can students participate in?',
            'a' => 'Our students get exclusive opportunities to participate in prestigious events such as Lakmé Fashion Week, London Fashion Week, New York Fashion Week and Dubai Fashion Week. These platforms allow students to present their designs, network with professionals, and gain real-world industry exposure.',
        ],
        [
            'q' => 'Are your courses government-recognised?',
            'a' => 'Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.',
        ],
        [
            'q' => 'Do you offer flexible learning options?',
            'a' => 'Yes, we offer 1-year certificate, 3-year B.Voc, 4-year B.Des, and 2-year M.Voc pathways with easy EMI and 0% interest fee plans.',
        ],
        [
            'q' => 'What support do students receive for job placements?',
            'a' => 'Our placement cell provides portfolio curation, resume-building, mock interviews, live internships, and direct recruiter connections.',
        ],
        [
            'q' => "How convenient is the institute's location for daily commuting?",
            'a' => 'Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station for effortless daily commuting.',
        ],
    ];
    $faqItems = !empty($spec?->faqs) ? $spec->faqs : $defaultFaqs;

    $defaultCertCards = [
        ['title' => 'One-Year Foundation Program', 'desc' => 'Build a strong base in fashion design, textiles and garment construction.', 'image' => 'images/programmes/cert-1yr-embroidery.jpg'],
        ['title' => 'Two-Years Advanced Program', 'desc' => 'Deepen your design skills with specialized learning and industry projects.', 'image' => 'images/why-choose/sketch-gown.jpg'],
        ['title' => '3 Years Specialization Certificate', 'desc' => 'A comprehensive program with advanced training, internships and a final collection.', 'image' => 'images/programmes/cert-3yr-sewing.jpg'],
        ['title' => 'Eight Semester 4 Years Super Specialization', 'desc' => 'An industry-aligned program for in-depth creative, technical and professional development.', 'image' => 'images/why-choose/designer-mannequin.jpg'],
    ];
    $certCards = !empty($spec?->cert_cards) ? $spec->cert_cards : $defaultCertCards;

    $studioCards = [
        ['title' => 'Design & Illustration', 'desc' => 'Concept sketches, colour stories and fashion portfolio plates.', 'image' => 'images/why-choose/sketch-gown.jpg', 'pos' => 'center 18%'],
        ['title' => 'Draping & Construction', 'desc' => 'Garment assembly, finishing and sewing lab practice.', 'image' => 'images/programmes/cert-3yr-sewing.jpg', 'pos' => 'center center'],
        ['title' => 'Textiles & Embroidery', 'desc' => 'Surface ornamentation, fabric study and couture craft.', 'image' => 'images/programmes/cert-1yr-embroidery.jpg', 'pos' => 'center center'],
        ['title' => 'Student Collections', 'desc' => 'Runway presentations and showcase events at NIF Global.', 'image' => 'images/gallery/gallery-04.jpg', 'pos' => 'center 20%'],
    ];

    $comparePoints = [
        ['label' => 'Curriculum', 'text' => 'Does it cover design, textiles, construction and industry tools?'],
        ['label' => 'Studio hours', 'text' => 'Do you get enough practice time in labs and studios?'],
        ['label' => 'Industry exposure', 'text' => 'Are there opportunities to work on live projects and real briefs?'],
        ['label' => 'Faculty', 'text' => 'Are the trainers experienced and industry-aware?'],
        ['label' => 'Recognition', 'text' => 'Are the programmes affiliated or credible?'],
        ['label' => 'Location', 'text' => 'Is it easily accessible by metro or railway?'],
        ['label' => 'Transparency', 'text' => 'Are fees, duration and course details clearly shared?'],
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
            'title' => 'Live internships',
            'icon' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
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
             style="object-position: 62% 28%;"
             alt="Fashion design studio with draped burgundy gown, sketches and swatches at NIF Global Ghatkopar">
        <div class="id-wrap id-hero-inner">
            <div class="id-hero-copy">
                <h1>{{ $spec?->main_heading ?: 'Best Fashion Design Institute in Mumbai' }}</h1>
                <p class="id-hero-line">Practical fashion design training at Sanghvi Square, Ghatkopar West.</p>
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

    {{-- 2. Introduction --}}
    <section class="id-intro-band" aria-label="About Fashion Design Courses">
        <div class="id-wrap">
            <p class="id-intro-copy">
                {{ $spec?->banner_text ?: 'At NIF Global Ghatkopar, we offer industry-relevant Fashion Design programmes that blend creative exploration with practical learning. Our curriculum is designed to nurture original thinking, build technical expertise and prepare students for diverse career opportunities in the fashion industry.' }}
            </p>
        </div>
    </section>

    {{-- 3. Fashion Design Courses & Programme Details --}}
    <section class="id-sec" aria-labelledby="courses-offered">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="courses-offered">Fashion design courses in <em>Mumbai and Ghatkopar</em></h2>
            </div>

            <div class="id-table-card" style="margin-top: 10px;">
                <div class="id-table-scroll">
                    <table class="id-table">
                        <caption>Fashion design courses at NIF Global Ghatkopar</caption>
                        <thead>
                            <tr>
                                <th scope="col">Programme</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Award</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Foundation Certificate in Fashion Design</td>
                                <td>1 year</td>
                                <td>Certificate</td>
                            </tr>
                            <tr>
                                <td>Advanced Certificate in Fashion Design</td>
                                <td>2 years</td>
                                <td>Advanced Certificate</td>
                            </tr>
                            <tr>
                                <td>Specialisation Certificate in Fashion Design</td>
                                <td>3 years</td>
                                <td>Specialisation Certificate</td>
                            </tr>
                            <tr>
                                <td>B.Voc in Fashion Design</td>
                                <td>3 years</td>
                                <td>B.Voc</td>
                            </tr>
                            <tr>
                                <td>B.Des in Fashion Design</td>
                                <td>4 years</td>
                                <td>B.Des</td>
                            </tr>
                            <tr>
                                <td>Super Specialisation in Fashion Design</td>
                                <td>4 years (8 semesters)</td>
                                <td>Super Specialisation</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Which programme is right for you? --}}
    <section class="id-sec" aria-labelledby="right-programme">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="right-programme">Which programme is <em>right for you?</em></h2>
            </div>

            <div class="id-card-grid-3" style="margin-top: 12px;">
                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/programmes/fashion-hero-flatlay.jpg') }}"
                             width="1344"
                             height="756"
                             loading="lazy"
                             alt="Fashion illustration, fabric swatches, shears and moodboard on studio table">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>After 12th</h3>
                        <p>Start your fashion design journey with foundation, advanced or degree programmes.</p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/why-choose/designer-desk.jpg') }}"
                             width="1248"
                             height="832"
                             loading="lazy"
                             style="object-position: center 22%;"
                             alt="Graduate student developing fashion sketches and design plans at studio desk">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>After graduation</h3>
                        <p>Build advanced design skills and specialise with higher-level programmes.</p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/why-choose/designer-mannequin.jpg') }}"
                             width="864"
                             height="1152"
                             loading="lazy"
                             style="object-position: center 20%;"
                             alt="Fashion designer draping silk garment on dress form in studio">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>Working professionals</h3>
                        <p>Upskill with flexible learning options. Ask about batch schedules.</p>
                    </div>
                </article>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('contact') }}">Talk to an advisor <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 5. What the programmes focus on --}}
    <section class="id-sec" aria-labelledby="programme-focus">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="programme-focus">What the programmes <em>focus on</em></h2>
            </div>

            <div class="id-pillars-strip">
                <div class="id-pillar-cell">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                    <span class="id-pillar-label">Industry<br>exposure</span>
                </div>
                <div class="id-pillar-cell">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                    <span class="id-pillar-label">Hands-on<br>training</span>
                </div>
                <div class="id-pillar-cell">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                    <span class="id-pillar-label">Expert<br>mentorship</span>
                </div>
                <div class="id-pillar-cell">
                    <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/></svg>
                    <span class="id-pillar-label">Placement<br>support</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Best fashion design institute in Mumbai: what to compare --}}
    <section class="id-sec" aria-labelledby="compare-colleges">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="compare-colleges">Best fashion design institute in Mumbai: <em>what to compare</em></h2>
            </div>

            <div class="id-checklist-box" style="margin-top: 12px;">
                <ul class="id-checklist">
                    @foreach($comparePoints as $point)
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

    {{-- 7. Industry events and studio work --}}
    <section class="id-sec" aria-labelledby="studio-work">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="studio-work">Industry events and <em>studio work</em></h2>
            </div>

            <div class="id-card-grid-4">
                @foreach($studioCards as $card)
                    <article class="id-studio-card">
                        <div class="id-studio-media">
                            <img src="{{ asset($card['image']) }}"
                                 loading="lazy"
                                 style="object-position: {{ $card['pos'] }};"
                                 alt="{{ $card['title'] }} at NIF Global Ghatkopar">
                        </div>
                        <div class="id-studio-body">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="id-section-cta">
                <a class="id-btn-outline" href="{{ route('gallery') }}">View full gallery <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 8. International Certification Programs --}}
    <section class="id-sec" aria-labelledby="certification-programmes">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="certification-programmes">{{ $spec?->cert_heading ?: 'International Certification Programs' }}</h2>
            </div>

            <div class="id-card-grid-4">
                @foreach($certCards as $card)
                    <article class="id-studio-card">
                        <div class="id-studio-media">
                            <img src="{{ asset($card['image'] ?? 'images/programmes/cert-1yr-embroidery.jpg') }}"
                                 loading="lazy"
                                 style="object-position: center 22%;"
                                 alt="{{ $card['title'] ?? '' }}">
                        </div>
                        <div class="id-studio-body">
                            <h3>{{ $card['title'] ?? '' }}</h3>
                            <p>{{ $card['desc'] ?? '' }}</p>
                            <a class="id-studio-link" href="{{ route('programmes') }}#programme-details">Know More &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- (NO separate Campus / Contact / Location section) --}}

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

    {{-- 10. Recognition and certifications (Reference Split Row) --}}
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

    {{-- 11. Fees, EMI and eligibility --}}
    <section class="id-sec" aria-labelledby="fees-eligibility">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="fees-eligibility">Fees, EMI and <em>eligibility</em></h2>
            </div>

            <div class="id-table-card" style="margin-top: 12px;">
                <div class="id-table-scroll">
                    <table class="id-table id-table--fees">
                        <caption>Fashion design eligibility, fee guidance and intake overview</caption>
                        <thead>
                            <tr>
                                <th scope="col">Eligibility</th>
                                <th scope="col">Fees</th>
                                <th scope="col">EMI plans</th>
                                <th scope="col">Next intake</th>
                                <th scope="col">Entrance test</th>
                                <th scope="col">M.Voc pathway</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Enquire for programme requirements</td>
                                <td>On enquiry</td>
                                <td>Easy EMI &amp; 0% interest plans</td>
                                <td>2027 admissions open</td>
                                <td>On enquiry</td>
                                <td>2 Years – M.Voc available</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('admission-2027') }}">Apply <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 12. Frequently asked questions --}}
    <section class="id-sec" aria-labelledby="fashion-faqs">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="fashion-faqs">Frequently asked <em>questions</em></h2>
            </div>

            <div class="id-faq-list">
                @foreach($faqItems as $idx => $faq)
                    <details class="fq id-faq" @if($idx === 0) open @endif>
                        <summary>
                            <h3>{{ $faq['q'] ?? '' }}</h3>
                            <span class="id-faq-toggle" aria-hidden="true">+</span>
                        </summary>
                        <div class="id-faq-body">
                            <p>{{ $faq['a'] ?? '' }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 13. Other programmes at NIF Global --}}
    <section class="id-sec" aria-labelledby="other-programmes">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="other-programmes">Other programmes at <em>NIF Global</em></h2>
            </div>

            <div class="id-other-wrap">
                <a class="id-other-card" href="{{ route('programmes.interior') }}">
                    <div class="id-other-media">
                        <img src="{{ asset('images/programmes/interior-hero-wide.jpg') }}"
                             width="1344"
                             height="756"
                             loading="lazy"
                             alt="Interior design programmes at NIF Global Ghatkopar">
                    </div>
                    <div class="id-other-copy">
                        <h3>Interior Design</h3>
                        <p>Explore our Interior Design programmes and build skills for residential, commercial and retail spaces.</p>
                    </div>
                    <span class="id-other-arrow" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </span>
                </a>

                <a class="id-btn-outline" href="{{ route('programmes') }}">All design programmes <span aria-hidden="true">&rarr;</span></a>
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
                'name' => $spec?->meta_title ?: 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar',
                'url' => $pageUrl,
                'inLanguage' => 'en-IN',
            ],
            [
                '@type' => 'Course',
                'name' => 'Fashion Design Courses at NIF Global Ghatkopar',
                'description' => 'Certificate, Diploma, B.Voc, B.Des and M.Voc Fashion Design programmes with practical studio training and industry exposure.',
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
                    'name' => $item['q'] ?? '',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['a'] ?? '',
                    ],
                ], $faqItems),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endsection
