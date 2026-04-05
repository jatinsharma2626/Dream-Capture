<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Services - Dream Capture | Expert video production, creative direction & post-production">
    <title>Services | Dream Capture</title>

    <!-- Google Font: Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           CSS VARIABLES / DESIGN TOKENS (same as new-home & new-about)
        ============================================================ */
        :root {
            --color-bg:          #000000;
            --color-bg-card:     #1c1c1c;
            --color-bg-card-alt: #141414;
            --color-text:        #ffffff;
            --color-text-muted:  #888888;
            --color-accent:      #EBB000;
            --color-accent-dark: #c99400;
            --color-border:      #222222;
            --font-family:       'Space Grotesk', sans-serif;
            --transition:        0.3s ease;
            --radius-btn:        100px;
            --radius-card:       8px;
        }

        /* ============================================================
           RESET & BASE
        ============================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html  { scroll-behavior: smooth; }
        body  {
            font-family: var(--font-family);
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.5;
            overflow-x: hidden;
        }
        img   { display: block; max-width: 100%; }
        a     { text-decoration: none; color: inherit; }
        ul    { list-style: none; }

        /* ============================================================
           UTILITY
        ============================================================ */
        .section-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-text-muted);
        }

        /* Yellow pill button */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: var(--color-accent);
            color: #000;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 6px 6px 20px;
            border-radius: var(--radius-btn);
            transition: background-color var(--transition);
            white-space: nowrap;
        }
        .btn-primary:hover { background-color: var(--color-accent-dark); }
        .btn-primary .btn-arrow {
            width: 36px; height: 36px;
            background-color: #000;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .btn-primary .btn-arrow svg {
            width: 14px; height: 14px;
            fill: none; stroke: #fff;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* ============================================================
           NAVBAR
        ============================================================ */
        #navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 20px 48px;
            display: flex; align-items: center; justify-content: space-between;
            background: transparent;
            transition: background-color var(--transition);
        }
        #navbar.scrolled {
            background-color: rgba(0,0,0,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .navbar__logo { display:flex; align-items:center; gap:10px; }
        .navbar__logo-icon {
            width:32px; height:32px;
            border:2px solid #fff; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
        }
        .navbar__logo-icon svg { width:16px; height:16px; fill:none; stroke:#fff; stroke-width:2; }
        .navbar__logo-text {
            font-size:20px; font-weight:700;
            letter-spacing:0.04em; text-transform:uppercase; color:#fff;
        }
        .navbar__menu-btn {
            display:flex; align-items:center; gap:12px;
            cursor:pointer; background:none; border:none;
            color:#fff; font-family:var(--font-family);
            font-size:13px; font-weight:500;
            letter-spacing:0.06em; text-transform:uppercase;
        }
        .navbar__menu-lines { display:flex; flex-direction:column; gap:5px; }
        .navbar__menu-lines span { display:block; width:22px; height:2px; background:#fff; }

        /* Full-screen nav overlay */
        #nav-overlay {
            position:fixed; inset:0; z-index:999;
            background-color:rgba(0,0,0,0.97);
            display:none; flex-direction:column;
            align-items:center; justify-content:center; gap:32px;
        }
        #nav-overlay.active { display:flex; }
        .nav-overlay__close {
            position:absolute; top:24px; right:48px;
            background:none; border:none;
            color:#fff; font-size:28px; cursor:pointer;
        }
        .nav-overlay__links { display:flex; flex-direction:column; align-items:center; gap:24px; }
        .nav-overlay__links a {
            font-size:42px; font-weight:700;
            letter-spacing:-0.02em; color:#fff;
            text-transform:uppercase; transition:color var(--transition);
        }
        .nav-overlay__links a:hover { color:var(--color-accent); }

        /* ============================================================
           SERVICES HERO SECTION
        ============================================================ */
        #services-hero-section {
            background-color: var(--color-bg);
            padding: 140px 48px 64px;
        }

        .services-hero__grid {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            gap: 40px;
            align-items: end;
        }

        .services-hero__label { padding-bottom: 4px; }

        .services-hero__center {}

        .services-hero__heading {
            font-size: clamp(40px, 6vw, 80px);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.0;
            color: #fff;
            margin-bottom: 16px;
        }

        .services-hero__subtitle {
            font-size: 15px;
            color: var(--color-text-muted);
            line-height: 1.65;
            max-width: 420px;
        }

        .services-hero__scroll {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #fff;
            white-space: nowrap;
            padding-bottom: 4px;
        }
        .services-hero__scroll svg {
            width: 14px; height: 14px;
            stroke: #fff; stroke-width: 2; fill: none;
        }

        /* ============================================================
           SERVICES LIST SECTION
        ============================================================ */
        #services-list-section {
            background-color: var(--color-bg);
            padding: 0 48px;
        }

        /* Each service row */
        .service-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border-top: 1px solid var(--color-border);
            min-height: 520px;
        }

        /* Image side */
        .service-row__image-wrap {
            overflow: hidden;
        }

        .service-row__image {
            width: 100%;
            height: 100%;
            min-height: 480px;
            background-size: cover;
            background-position: center;
            transition: transform 0.6s ease;

            /* REPLACE with actual service image:
               background-image: url('/path/to/service.jpg'); */
        }
        .service-row:hover .service-row__image { transform: scale(1.03); }

        /* Placeholder image colors — swap with real photos */
        .service-row--1 .service-row__image {
            background-image: linear-gradient(160deg, #0a1a10, #1a3d20, #050f08);
        }
        .service-row--2 .service-row__image {
            background-image: linear-gradient(160deg, #1a1000, #3d2800, #0a0800);
        }
        .service-row--3 .service-row__image {
            background-image: linear-gradient(160deg, #0a1020, #102040, #050810);
        }
        .service-row--4 .service-row__image {
            background-image: linear-gradient(160deg, #1a0010, #3d0020, #0a0008);
        }

        /* Content side */
        .service-row__content {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 56px 48px;
        }

        .service-row__number {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.08em;
            color: var(--color-text-muted);
            margin-bottom: 32px;
        }

        .service-row__title {
            font-size: clamp(28px, 3.5vw, 48px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: #fff;
            margin-bottom: 20px;
        }

        .service-row__desc {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.75;
            max-width: 420px;
            flex: 1;
        }

        .service-row__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 40px;
        }

        .service-row__tag {
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            background-color: #1e1e1e;
            border: 1px solid #333;
            padding: 8px 16px;
            border-radius: 100px;
            transition: border-color var(--transition);
        }
        .service-row__tag:hover { border-color: #555; }

        /* Reversed row: image right, content left */
        .service-row--reverse .service-row__image-wrap { order: 2; }
        .service-row--reverse .service-row__content     { order: 1; }

        /* ============================================================
           PROCESS SECTION
        ============================================================ */
        #process-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
            border-top: 1px solid var(--color-border);
        }

        .process-header {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            align-items: start;
            gap: 40px;
            margin-bottom: 72px;
        }
        .process-header__label  { padding-top: 6px; }
        .process-header__title  {
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 700; letter-spacing: -0.02em; line-height: 1.1;
        }
        .process-header__meta {
            display: flex; flex-direction: column;
            align-items: flex-end; gap: 16px;
        }
        .process-header__desc {
            font-size: 14px; color: var(--color-text-muted);
            line-height: 1.6; max-width: 280px; text-align: right;
        }

        /* Steps grid — 4 columns */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background-color: var(--color-border);
            border: 1px solid var(--color-border);
        }

        .process-step {
            background-color: var(--color-bg);
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .process-step__number {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.1em;
            color: var(--color-text-muted);
            text-transform: uppercase;
        }

        .process-step__title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #fff;
        }

        .process-step__desc {
            font-size: 13px;
            color: var(--color-text-muted);
            line-height: 1.7;
        }

        /* ============================================================
           STATS SECTION
        ============================================================ */
        #stats-section {
            background-color: var(--color-bg);
            padding: 80px 48px;
            border-top: 1px solid var(--color-border);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background-color: var(--color-border);
            border: 1px solid var(--color-border);
        }

        .stat-cell {
            background-color: var(--color-bg);
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .stat-cell__value {
            font-size: clamp(40px, 5vw, 64px);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1;
            color: #fff;
        }

        .stat-cell__value span {
            color: var(--color-accent);
        }

        .stat-cell__label {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        /* ============================================================
           CTA SECTION
        ============================================================ */
        #cta-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            text-align: center;
            padding: 80px 48px;
            overflow: hidden;

            /* REPLACE with actual cta bg image:
               background-image: url('/path/to/cta-bg.jpg'); */
            background-image: linear-gradient(160deg, #1a0a00, #3d1500, #2d0f00, #100800);
            background-size: cover; background-position: center;
        }
        #cta-section::before {
            content: ''; position: absolute; inset: 0;
            background: rgba(0,0,0,0.45); z-index: 1;
        }
        .cta__content {
            position: relative; z-index: 2;
            display: flex; flex-direction: column;
            align-items: center; gap: 24px;
            max-width: 900px;
        }
        .cta__label {
            font-size: 11px; font-weight: 600;
            letter-spacing: 0.16em; text-transform: uppercase;
            color: rgba(255,255,255,0.7);
        }
        .cta__heading {
            font-size: clamp(30px, 4.5vw, 60px);
            font-weight: 700; line-height: 1.1;
            letter-spacing: -0.02em; color: #fff;
        }

        /* ============================================================
           FOOTER SECTION (same as other pages)
        ============================================================ */
        #footer-section {
            background-color: var(--color-bg);
            padding: 80px 48px 0;
        }
        .footer__top {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1.5fr;
            gap: 40px;
            padding-bottom: 60px;
            border-bottom: 1px solid #1a1a1a;
        }
        .footer__brand-image {
            width: 100%; max-width: 340px; aspect-ratio: 4/3;
            border-radius: var(--radius-card); overflow: hidden;
            background-image: linear-gradient(160deg, #0a1520, #102030, #050a10);
            background-size: cover; background-position: center;
        }
        .footer__nav-group { display:flex; flex-direction:column; gap:20px; }
        .footer__nav-title { font-size:15px; font-weight:600; color:#fff; }
        .footer__nav-list { display:flex; flex-direction:column; gap:12px; }
        .footer__nav-list a { font-size:14px; color:var(--color-text-muted); transition:color var(--transition); }
        .footer__nav-list a:hover { color:#fff; }
        .footer__social-list { display:flex; flex-direction:column; }
        .footer__social-item {
            display:flex; align-items:center; justify-content:space-between;
            padding:14px 0; border-bottom:1px solid #1e1e1e;
            font-size:14px; color:var(--color-text-muted);
            transition:color var(--transition); cursor:pointer;
        }
        .footer__social-item:hover { color:#fff; }
        .footer__social-item svg { width:14px; height:14px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }
        .footer__brand-name {
            text-align:center;
            font-size:clamp(60px, 12vw, 180px);
            font-weight:700; letter-spacing:-0.04em;
            text-transform:uppercase; color:#fff;
            line-height:1; padding:20px 0 0; overflow:hidden;
        }

        /* ============================================================
           RESPONSIVE — TABLET (max 1024px)
        ============================================================ */
        @media (max-width: 1024px) {
            #navbar,
            #services-hero-section,
            #services-list-section,
            #process-section,
            #stats-section,
            #cta-section,
            #footer-section { padding-left: 32px; padding-right: 32px; }

            .services-hero__grid { grid-template-columns: 1fr 1fr; }
            .services-hero__label { display: none; }

            .process-header,
            .process-header { grid-template-columns: 1fr; }
            .process-header__meta { align-items: flex-start; }
            .process-header__desc { text-align: left; }

            .process-steps { grid-template-columns: 1fr 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }

            .footer__top { grid-template-columns: 1fr 1fr; }

            .service-row__content { padding: 40px 40px 36px; }
        }

        /* ============================================================
           RESPONSIVE — MOBILE (max 640px)
        ============================================================ */
        @media (max-width: 640px) {
            #navbar { padding: 16px 20px; }

            #services-hero-section { padding: 120px 20px 48px; }

            #services-list-section,
            #process-section,
            #stats-section,
            #cta-section,
            #footer-section { padding: 60px 20px; }

            .services-hero__grid { grid-template-columns: 1fr; gap: 20px; }
            .services-hero__scroll { display: none; }

            .service-row {
                grid-template-columns: 1fr;
                min-height: auto;
            }
            .service-row__image-wrap { order: 1 !important; }
            .service-row__content    { order: 2 !important; padding: 32px 20px; }
            .service-row__image      { min-height: 280px; }

            .process-steps { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }

            .footer__top { grid-template-columns: 1fr; }
            .footer__brand-name { font-size: 14vw; }
        }
    </style>
</head>
<body>

<!-- ================================================================
     NAV OVERLAY
================================================================ -->
<div id="nav-overlay">
    <button class="nav-overlay__close" id="nav-close-btn" aria-label="Close menu">&times;</button>
    <nav class="nav-overlay__links">
        <a href="/">Homepage</a>
        <a href="/about">About Us</a>
        <a href="/services">Services</a>
        <a href="/projects">Projects</a>
        <a href="/blog">Blog</a>
        <a href="/contact">Contact Us</a>
    </nav>
</div>

<!-- ================================================================
     NAVBAR
================================================================ -->
<header id="navbar">
    <a href="/" class="navbar__logo">
        <div class="navbar__logo-icon">
            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                <circle cx="8" cy="8" r="5"/>
                <circle cx="8" cy="8" r="2"/>
            </svg>
        </div>
        <span class="navbar__logo-text">Dream Capture</span>
    </a>
    <button class="navbar__menu-btn" id="menu-open-btn" aria-label="Open menu">
        MENU
        <div class="navbar__menu-lines">
            <span></span>
            <span></span>
        </div>
    </button>
</header>


<!-- ================================================================
     SERVICES HERO SECTION
================================================================ -->
<section id="services-hero-section">
    <div class="services-hero__grid">

        <!-- Left: section label -->
        <div class="services-hero__label">
            <span class="section-label">Our Services</span>
        </div>

        <!-- Center: heading + subtitle -->
        <div class="services-hero__center">
            <h1 class="services-hero__heading">
                {{ $hero['heading'] ?? 'What We Offer' }}
            </h1>
            <p class="services-hero__subtitle">
                {{ $hero['subtitle'] ?? 'Delivering expert video production services that elevate brands and bring stories to life.' }}
            </p>
        </div>

        <!-- Right: scroll down -->
        <div class="services-hero__scroll">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>

    </div>
</section>


<!-- ================================================================
     SERVICES LIST SECTION
================================================================ -->
<section id="services-list-section">

    @php
        $services = $services ?? [
            [
                'number'      => '01',
                'title'       => 'Video Production',
                'description' => 'We handle every stage from concept to filming, creating visuals that capture emotion and inspire audiences. From pre-production planning to on-location shooting, our team ensures every frame is crafted with purpose and precision.',
                'tags'        => ['Commercials', 'Brand Films', 'Product Videos', 'Corporate Shoots', 'Event Coverage'],
                'image_url'   => '',
                'reverse'     => false,
            ],
            [
                'number'      => '02',
                'title'       => 'Creative Direction',
                'description' => 'Strategic creative vision that transforms your brand story into compelling visual narratives. We develop the concept, script, and visual language that makes your campaign stand out and resonate deeply with your audience.',
                'tags'        => ['Concept Development', 'Scriptwriting', 'Storyboarding', 'Art Direction', 'Campaign Planning'],
                'image_url'   => '',
                'reverse'     => true,
            ],
            [
                'number'      => '03',
                'title'       => 'Post-Production & Editing',
                'description' => 'We refine your footage with expert editing, sound design, and color grading for cinematic perfection. Our post-production team transforms raw footage into a polished final product that exceeds expectations.',
                'tags'        => ['Video Editing', 'Color Grading', 'Motion Graphics', 'Sound Design', 'Visual Effects'],
                'image_url'   => '',
                'reverse'     => false,
            ],
            [
                'number'      => '04',
                'title'       => 'Brand Identity & Strategy',
                'description' => 'We craft comprehensive visual identities and strategic frameworks that position your brand with confidence. From logo design to full brand guidelines, we ensure consistency across every touchpoint.',
                'tags'        => ['Brand Identity', 'Visual Strategy', 'Style Guides', 'Logo Design', 'Brand Consulting'],
                'image_url'   => '',
                'reverse'     => true,
            ],
        ];
    @endphp

    @foreach($services as $index => $service)
        <div class="service-row service-row--{{ $index + 1 }} {{ $service['reverse'] ? 'service-row--reverse' : '' }}">

            <!-- Image side -->
            <div class="service-row__image-wrap">
                <div class="service-row__image"
                    {{-- style="background-image: url('{{ $service['image_url'] }}')" --}}
                ></div>
            </div>

            <!-- Content side -->
            <div class="service-row__content">
                <div>
                    <div class="service-row__number">{{ $service['number'] }}</div>
                    <h2 class="service-row__title">{{ $service['title'] }}</h2>
                    <p class="service-row__desc">{{ $service['description'] }}</p>
                </div>
                <div class="service-row__tags">
                    @foreach($service['tags'] as $tag)
                        <span class="service-row__tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>

        </div>
    @endforeach

</section>


<!-- ================================================================
     PROCESS SECTION
================================================================ -->
<section id="process-section">

    <div class="process-header">
        <div class="section-label process-header__label">How We Work</div>
        <h2 class="process-header__title">Our Process</h2>
        <div class="process-header__meta">
            <p class="process-header__desc">
                {{ $processIntro ?? 'A proven, streamlined workflow that delivers results on time and on budget, every time.' }}
            </p>
            <a href="/contact" class="btn-primary">
                Get Started
                <span class="btn-arrow">
                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <line x1="2" y1="12" x2="12" y2="2"/>
                        <polyline points="5,2 12,2 12,9"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>

    {{-- Process steps — dynamic from controller --}}
    <div class="process-steps">
        @php
            $processSteps = $processSteps ?? [
                [
                    'number' => 'Step 01',
                    'title'  => 'Discovery',
                    'desc'   => 'We start by understanding your brand, goals, target audience, and vision through in-depth consultation sessions.',
                ],
                [
                    'number' => 'Step 02',
                    'title'  => 'Pre-Production',
                    'desc'   => 'Concept development, scripting, storyboarding, location scouting, and crew scheduling before a single camera rolls.',
                ],
                [
                    'number' => 'Step 03',
                    'title'  => 'Production',
                    'desc'   => 'On-location filming with professional equipment, expert crew, and tight direction to capture every perfect frame.',
                ],
                [
                    'number' => 'Step 04',
                    'title'  => 'Post & Delivery',
                    'desc'   => 'Expert editing, color grading, sound design, and revisions until the final product meets the highest standard.',
                ],
            ];
        @endphp
        @foreach($processSteps as $step)
            <div class="process-step">
                <div class="process-step__number">{{ $step['number'] }}</div>
                <h3 class="process-step__title">{{ $step['title'] }}</h3>
                <p class="process-step__desc">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>

</section>


<!-- ================================================================
     STATS SECTION
================================================================ -->
<section id="stats-section">
    <div class="stats-grid">
        @php
            $stats = $stats ?? [
                ['value' => '250', 'suffix' => '+', 'label' => 'Projects Completed'],
                ['value' => '98',  'suffix' => '%', 'label' => 'Client Satisfaction Rate'],
                ['value' => '12',  'suffix' => '+', 'label' => 'Years of Experience'],
                ['value' => '40',  'suffix' => '+', 'label' => 'Industry Awards'],
            ];
        @endphp
        @foreach($stats as $stat)
            <div class="stat-cell">
                <div class="stat-cell__value">{{ $stat['value'] }}<span>{{ $stat['suffix'] }}</span></div>
                <div class="stat-cell__label">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>


<!-- ================================================================
     CTA SECTION
================================================================ -->
<section id="cta-section"
    {{-- style="background-image: url('{{ $cta['bg_image'] ?? '' }}')" --}}
>
    <div class="cta__content">
        <span class="cta__label">{{ $cta['label'] ?? 'Lets Work Together' }}</span>
        <h2 class="cta__heading">
            {{ $cta['heading'] ?? "Ready to bring your vision to life? Let's create stunning visuals that captivate, inspire, and deliver results." }}
        </h2>
        <a href="/contact" class="btn-primary">
            Contact Us
            <span class="btn-arrow">
                <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                    <line x1="2" y1="12" x2="12" y2="2"/>
                    <polyline points="5,2 12,2 12,9"/>
                </svg>
            </span>
        </a>
    </div>
</section>


<!-- ================================================================
     FOOTER SECTION
================================================================ -->
<footer id="footer-section">
    <div class="footer__top">

        <div class="footer__brand-image"
            {{-- style="background-image: url('{{ $footer['image'] ?? '' }}')" --}}
        ></div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">Main Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/">Homepage</a></li>
                <li><a href="/about">About us</a></li>
                <li><a href="/contact">Contact us</a></li>
                <li><a href="/404">404</a></li>
            </ul>
        </div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">CMS Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/services">Services</a></li>
                <li><a href="/projects">Projects</a></li>
                <li><a href="/blog">Blogs</a></li>
            </ul>
        </div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">Follow us on</div>
            <ul class="footer__social-list">
                @php
                    $socials = $socials ?? [
                        ['name' => 'Facebook',  'url' => '#'],
                        ['name' => 'Instagram', 'url' => '#'],
                        ['name' => 'X-Twitter', 'url' => '#'],
                        ['name' => 'Dribbble',  'url' => '#'],
                        ['name' => 'Youtube',   'url' => '#'],
                    ];
                @endphp
                @foreach($socials as $social)
                    <li>
                        <a href="{{ $social['url'] }}" class="footer__social-item" target="_blank" rel="noopener noreferrer">
                            {{ $social['name'] }}
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <line x1="2" y1="12" x2="12" y2="2"/>
                                <polyline points="5,2 12,2 12,9"/>
                            </svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer__brand-name">Dream Capture</div>
</footer>


<!-- ================================================================
     JAVASCRIPT
================================================================ -->
<script>
    /* Navbar scroll effect */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    /* Nav overlay open / close */
    const navOverlay  = document.getElementById('nav-overlay');
    const menuOpenBtn = document.getElementById('menu-open-btn');
    const navCloseBtn = document.getElementById('nav-close-btn');

    menuOpenBtn.addEventListener('click', () => {
        navOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    navCloseBtn.addEventListener('click', () => {
        navOverlay.classList.remove('active');
        document.body.style.overflow = '';
    });
</script>

</body>
</html>
