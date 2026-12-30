@extends('layouts.app')

@section('html_lang', 'en-IN')
@section('title', 'Fashion Design Institute in Mumbai | Courses in Ghatkopar')
@section('meta_description', 'Fashion design courses in Ghatkopar: certificate, diploma, B.Voc and B.Des at NIF Global. Studio projects and portfolio support. Enquire today.')
@section('meta_robots', 'index, follow')
@section('og_image', asset('images/programmes/fashion-hero-flatlay.jpg'))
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
    $lastUpdatedIso = '2026-12-29';
    $lastUpdatedLabel = 'December 29, 2026';
    $pageUrl = $seoPageRule?->canonical_url ?: url('/best-fashion-design-institute-in-mumbai');

    $programmes = [
        ['name' => 'Foundation Certificate in Fashion Design', 'duration' => '1 year', 'award' => 'Certificate', 'type' => 'cert'],
        ['name' => 'Advanced Certificate in Fashion Design', 'duration' => '2 years', 'award' => 'Advanced Certificate', 'type' => 'cert'],
        ['name' => 'Specialisation Certificate in Fashion Design', 'duration' => '3 years', 'award' => 'Specialisation Certificate', 'type' => 'cert'],
        ['name' => 'B.Voc in Fashion Design', 'duration' => '3 years', 'award' => 'B.Voc', 'type' => 'deg'],
        ['name' => 'B.Des in Fashion Design', 'duration' => '4 years', 'award' => 'B.Des', 'type' => 'deg'],
        ['name' => 'Super Specialisation in Fashion Design', 'duration' => '4 years (8 semesters)', 'award' => 'Super Specialisation', 'type' => 'deg'],
    ];

    $comparePoints = [
        ['label' => 'Curriculum', 'text' => 'Current software, textiles and garment construction taught in each year'],
        ['label' => 'Studio hours', 'text' => 'How much time students spend on live projects'],
        ['label' => 'Industry exposure', 'text' => 'Real briefs, site visits and recruiter contact'],
        ['label' => 'Faculty', 'text' => 'Teachers with industry experience, named on the page'],
        ['label' => 'Recognition', 'text' => 'Documents for approvals and affiliations'],
        ['label' => 'Location', 'text' => 'Commute from your home'],
        ['label' => 'Transparency', 'text' => 'Published fees, eligibility and intake dates'],
    ];

    $studioCards = [
        ['title' => 'Design & Illustration', 'desc' => 'Concept sketches, colour stories and fashion portfolio plates.', 'image' => 'images/why-choose/sketch-gown.jpg', 'w' => 864, 'h' => 1152, 'pos' => 'center 18%'],
        ['title' => 'Draping & Construction', 'desc' => 'Garment assembly, finishing and sewing lab practice.', 'image' => 'images/programmes/cert-3yr-sewing.jpg', 'w' => 1344, 'h' => 756, 'pos' => 'center center'],
        ['title' => 'Textiles & Embroidery', 'desc' => 'Surface ornamentation, fabric study and couture craft.', 'image' => 'images/programmes/cert-1yr-embroidery.jpg', 'w' => 1344, 'h' => 756, 'pos' => 'center center'],
        ['title' => 'Student Collections', 'desc' => 'Student garments and studio showcase at NIF Global Ghatkopar.', 'image' => 'images/gallery/gallery-04.jpg', 'w' => 1024, 'h' => 576, 'pos' => 'center 20%'],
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
            'icon' => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.59 13.51 6.83 3.98M15.41 6.51l-6.82 3.98"/>',
        ],
    ];

    $recognitions = [
        ['title' => 'NSDC / Skill India approval', 'text' => 'Verification details available from the admissions office.'],
        ['title' => 'Government of Maharashtra affiliation', 'text' => 'Affiliation reference available on request.'],
        ['title' => 'NIF Global and London School of Trends (LST) certificates', 'text' => 'Certificate details shared during admission counselling.'],
    ];

    $faqItems = [
        [
            'q' => 'Which fashion design course is best after 12th?',
            'short' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table above.',
            'a' => 'It depends on whether you want a degree or a shorter practical certificate. Compare the programme table above.',
            'link_url' => url('/blogs/b-des-vs-bvoc-in-fashion-design-which-course-is-right-for-you'),
            'link_text' => 'B.Des vs B.Voc in fashion design',
            'link_prefix' => 'For a deeper comparison, read ',
        ],
        [
            'q' => 'What placement support is offered?',
            'short' => 'Portfolio curation, résumé building, mock interviews, live internships and direct recruiter connections.',
            'a' => 'Portfolio curation, résumé building, mock interviews, live internships and direct recruiter connections.',
        ],
        [
            'q' => 'Is the location convenient?',
            'short' => "Yes. The campus is about two minutes' walk from Ghatkopar West Metro and the local train station.",
            'a' => "Yes. The campus is about two minutes' walk from Ghatkopar West Metro and the local train station.",
        ],
        [
            'q' => 'Which is the best institute for fashion design in Mumbai?',
            'short' => 'The right institute depends on your goal, budget and schedule. Compare curriculum, studio hours, faculty, recognition and fees using the checklist above.',
            'a' => 'The right institute depends on your goal, budget and schedule. Compare curriculum, studio hours, faculty, recognition and fees using the checklist above. Then visit the campus or call to ask for the course outline.',
        ],
    ];
@endphp

<div class="id-page">
    {{-- 1. Hero --}}
    <section class="id-hero">
        <img class="id-hero-bg"
             src="{{ asset($heroImage) }}"
             width="1344"
             height="756"
             fetchpriority="high"
             loading="eager"
             style="object-position: 62% 28%;"
             alt="Fashion design students working on garment construction at NIF Global Ghatkopar studio">
        <div class="id-wrap id-hero-inner">
            <div class="id-hero-copy">
                <h1>Fashion Design Institute in Mumbai: Courses in Ghatkopar</h1>
                <p class="id-hero-line">Practical fashion design training at Sanghvi Square, Ghatkopar West.</p>
                <div class="id-hero-actions">
                    <a class="id-btn-hero" href="{{ route('admission-2027') }}?course=fashion">Apply now <span aria-hidden="true">&rarr;</span></a>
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
            <p class="id-intro-copy id-intro-copy--lg">
                NIF Global Ghatkopar is a <strong>fashion design institute in Mumbai</strong>, located at Sanghvi Square, Ghatkopar West.
                We offer fashion designing courses from one-year certificates to four-year B.Des degrees.
                Each programme covers design development, textiles and garment construction, so students build a portfolio while they study.
            </p>
        </div>
    </section>

    {{-- 3. Programmes --}}
    <section class="id-sec" aria-labelledby="courses-offered">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="courses-offered">Fashion design courses in <em>Mumbai and Ghatkopar</em></h2>
            </div>
            <p class="id-sec-sub"><strong>Short answer:</strong> NIF Global Ghatkopar offers six fashion design programmes, from a one-year Foundation Certificate to a four-year B.Des or Super Specialisation.</p>
            <p class="id-sec-sub" style="margin-top: -6px;">Our fashion design classes in Mumbai run as full programmes, from a one-year certificate to a four-year degree. Contact our admissions team to confirm batch timings and intake dates.</p>

            <div class="id-table-card">
                <div class="id-table-scroll">
                    <table class="id-table id-table--stack">
                        <caption>Fashion design programmes at NIF Global Ghatkopar</caption>
                        <thead>
                            <tr>
                                <th scope="col">Programme</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Award</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($programmes as $prog)
                                <tr>
                                    <td data-label="Programme">
                                        <span class="id-prog-name">
                                            <span class="id-prog-ic" aria-hidden="true">
                                                @if($prog['type'] === 'deg')
                                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                                @else
                                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                                @endif
                                            </span>
                                            <span>{{ $prog['name'] }}</span>
                                        </span>
                                    </td>
                                    <td data-label="Duration">{{ $prog['duration'] }}</td>
                                    <td data-label="Award">{{ $prog['award'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="id-table-footnote">Fees: On enquiry until confirmed. Explore <a class="id-link" href="{{ route('programmes') }}">all design programmes</a>.</p>
        </div>
    </section>

    {{-- 4. Which programme is right for you --}}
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
                             alt="Student fashion illustration sketch, fabric swatches and tools at studio desk">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>Fashion design course after 12th: which one should I choose?</h3>
                        <p><strong>Short answer:</strong> A Foundation Certificate or a B.Des or B.Voc degree are the main starting points. A degree gives a longer academic route; a certificate gives a shorter, practical start.</p>
                        <p class="id-card-links">
                            Read: <a class="id-link" href="{{ url('/blogs/fashion-design-course-after-10th-and-12th') }}">fashion design after 10th and 12th</a> &bull;
                            <a class="id-link" href="{{ url('/blogs/diploma-vs-degree-in-fashion-design-whats-best-for-you') }}">diploma vs degree in fashion design</a>
                        </p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/why-choose/designer-desk.jpg') }}"
                             width="1248"
                             height="832"
                             loading="lazy"
                             style="object-position: center 22%;"
                             alt="Graduate student refining design sheets and portfolio work at NIF Global studio">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>After graduation</h3>
                        <p>An Advanced or Specialisation Certificate adds focused fashion design skills without repeating a full degree.</p>
                    </div>
                </article>

                <article class="id-photo-card">
                    <div class="id-photo-card-media">
                        <img src="{{ asset('images/why-choose/designer-mannequin.jpg') }}"
                             width="864"
                             height="1152"
                             loading="lazy"
                             style="object-position: center 20%;"
                             alt="Working professional draping a garment on a dress form in design studio">
                    </div>
                    <div class="id-photo-card-body">
                        <h3>Which fashion design course in Ghatkopar suits working professionals?</h3>
                        <p><strong>Short answer:</strong> Contact our admissions team to confirm current class timings and any weekend or evening batch schedules.</p>
                    </div>
                </article>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('contact') }}">Talk to an advisor <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 5. Focus areas (2 x 2 desktop, 1 col mobile) --}}
    <section class="id-sec" aria-labelledby="programme-focus">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="programme-focus">What the programmes <em>focus on</em></h2>
            </div>

            <div class="id-focus-grid-2">
                <article class="id-focus-cell">
                    <span class="id-focus-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3h4l-1 5 3 5 3 8H5l3-8 3-5-1-5Zm0 0L8 5m6-2 2 2"/></svg>
                    </span>
                    <div>
                        <h3>Industry exposure</h3>
                        <p>Students see how the fashion industry works through industry-relevant projects.</p>
                    </div>
                </article>

                <article class="id-focus-cell">
                    <span class="id-focus-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                    </span>
                    <div>
                        <h3>Hands-on training</h3>
                        <p>Garment construction, textiles and design development in the studio.</p>
                    </div>
                </article>

                <article class="id-focus-cell">
                    <span class="id-focus-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6.5 20v-1.5a5.5 5.5 0 0 1 11 0V20"/></svg>
                    </span>
                    <div>
                        <h3>Expert mentorship</h3>
                        <p>Guided studio learning with experienced faculty. Visit the campus or contact admissions for current faculty profiles.</p>
                    </div>
                </article>

                <article class="id-focus-cell">
                    <span class="id-focus-ic" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/></svg>
                    </span>
                    <div>
                        <h3>Placement support</h3>
                        <p>Explained in the <a class="id-link" href="#placement-support">Placement support</a> section below.</p>
                    </div>
                </article>
            </div>

            <p class="id-inline-links">
                Read <a class="id-link" href="{{ route('why-us') }}">why students choose NIF Global</a>.
            </p>
        </div>
    </section>

    {{-- 6. College comparison --}}
    <section class="id-sec" aria-labelledby="compare-colleges">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="compare-colleges">Best fashion design institute in Mumbai: <em>what to compare</em></h2>
            </div>
            <p class="id-sec-sub">If you are searching for the best fashion design institute in Ghatkopar or the best fashion institute in Mumbai, use this checklist. It works for any institute, including NIF Global. Check these points:</p>

            <div class="id-checklist-box">
                <ul class="id-checklist">
                    @foreach($comparePoints as $point)
                        <li>
                            <span class="id-check-ic" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span><strong>{{ $point['label'] }}:</strong> {{ $point['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="id-inline-links">
                Compare further:
                <a class="id-link" href="{{ url('/blogs/top-fashion-designing-colleges-in-mumbai') }}">top fashion designing colleges in Mumbai</a>
                <span class="id-sep" aria-hidden="true">|</span>
                <a class="id-link" href="{{ url('/blogs/online-vs-offline-fashion-design-courses-in-mumbai') }}">online vs offline fashion design courses</a>
            </p>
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
                    <figure class="id-studio-card">
                        <div class="id-studio-media">
                            <img src="{{ asset($card['image']) }}"
                                 width="{{ $card['w'] }}"
                                 height="{{ $card['h'] }}"
                                 loading="lazy"
                                 style="object-position: {{ $card['pos'] }};"
                                 alt="{{ $card['title'] }} — student work at NIF Global Ghatkopar">
                        </div>
                        <figcaption>
                            <strong>{{ $card['title'] }}</strong>
                            <span>{{ $card['desc'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="id-studio-notes">
                <p><strong>Studio projects:</strong> Students work on garment construction and design briefs in the studio.</p>
                <p><strong>Final collection:</strong> Contact admissions to confirm final collection or showcase details for Specialisation and Super Specialisation pathways.</p>
            </div>

            <div class="id-section-cta">
                <a class="id-btn-outline" href="{{ route('gallery') }}">View full gallery <span aria-hidden="true">&rarr;</span></a>
            </div>
            <p class="id-inline-links">See student work in the <a class="id-link" href="{{ route('gallery') }}">gallery</a>.</p>
        </div>
    </section>

    {{-- 8. Campus, contact and location --}}
    <section class="id-sec" aria-labelledby="campus-location">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="campus-location">Campus, contact and <em>location</em></h2>
            </div>

            <div class="id-campus-grid">
                <div class="id-campus-info">
                    <p>
                        Looking for fashion design colleges in Ghatkopar? NIF Global Ghatkopar is a fashion design institute in Ghatkopar, Mumbai.
                        The campus is at Sanghvi Square, Ghatkopar West, about two minutes&rsquo; walk from Ghatkopar West Metro and the local train station.
                        For more on studying in the area, read our <a class="id-link" href="{{ url('/blogs/best-fashion-design-institute-in-ghatkopar') }}">fashion design institute in Ghatkopar guide</a>.
                    </p>
                    <address class="id-campus-addr">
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

                <div class="id-campus-media">
                    <div class="id-campus-entrance">
                        <img src="{{ asset('images/contact-campus.jpg') }}"
                             width="546"
                             height="408"
                             loading="lazy"
                             alt="NIF Global Ghatkopar campus reception at Sanghvi Square">
                    </div>
                    <div class="id-campus-map">
                        <iframe title="NIF Global Ghatkopar location map"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q=NIF%20Global%20Ghatkopar%20Mumbai&z=15&output=embed"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Placement support --}}
    <section class="id-sec" id="placement-support" aria-labelledby="placement-heading">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="placement-heading">Placement <em>support</em></h2>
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

    {{-- 10. Recognition and certifications --}}
    <section class="id-sec" aria-labelledby="recognition-certifications">
        <div class="id-wrap">
            <div class="id-recog-row">
                <div>
                    <h2 id="recognition-certifications">Recognition and certifications</h2>
                    <p class="id-inline-links" style="text-align: left; margin-top: 6px;">Learn more <a class="id-link" href="{{ route('about') }}">About NIF Global</a>.</p>
                </div>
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
                    <table class="id-table id-table--meta">
                        <caption>Fashion design eligibility, fees, EMI and intake details</caption>
                        <thead>
                            <tr>
                                <th scope="col">Item</th>
                                <th scope="col">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Eligibility</th>
                                <td>Enquire for programme-wise minimum qualification</td>
                            </tr>
                            <tr>
                                <th scope="row">Fees</th>
                                <td>On enquiry (programme-wise fee table shared by admissions)</td>
                            </tr>
                            <tr>
                                <th scope="row">EMI plans</th>
                                <td>On enquiry &mdash; confirm current payment terms with our finance team</td>
                            </tr>
                            <tr>
                                <th scope="row">Next intake</th>
                                <td>On enquiry &mdash; contact the campus for upcoming batch start dates</td>
                            </tr>
                            <tr>
                                <th scope="row">Entrance test</th>
                                <td>On enquiry</td>
                            </tr>
                            <tr>
                                <th scope="row">M.Voc pathway</th>
                                <td>Confirm current availability with the admissions team</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p class="id-inline-links">Apply through our <a class="id-link" href="{{ route('admission-2027') }}">2027 admissions page</a>.</p>

            <div class="id-section-cta">
                <a class="id-btn-maroon" href="{{ route('admission-2027') }}">Apply <span aria-hidden="true">&rarr;</span></a>
            </div>
        </div>
    </section>

    {{-- 12. Frequently asked questions (matches FAQPage JSON-LD verbatim) --}}
    <section class="id-sec" aria-labelledby="fashion-faqs">
        <div class="id-wrap">
            <div class="id-sec-head">
                <h2 id="fashion-faqs">Frequently asked <em>questions</em></h2>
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
                                @if(!empty($faq['link_url']))
                                    {{ $faq['link_prefix'] }}<a class="id-link" href="{{ $faq['link_url'] }}">{{ $faq['link_text'] }}</a>.
                                @endif
                            </p>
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
                             alt="Interior design studio at NIF Global Ghatkopar">
                    </div>
                    <div class="id-other-copy">
                        <h3>Interior Design</h3>
                        <p>Interested in interiors too? Read about our <strong>interior design programmes at NIF Global</strong>.</p>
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
                'name' => 'Fashion Design Institute in Mumbai | Courses in Ghatkopar',
                'inLanguage' => 'en-IN',
                'dateModified' => $lastUpdatedIso,
                'about' => ['@id' => url('/') . '/#organization'],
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
