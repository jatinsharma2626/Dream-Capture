<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Dream Capture - Let's Connect for collaborations, inquiries & creative opportunities">
    <title>Contact Us | Dream Capture</title>

    <!-- Google Font: Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           CSS VARIABLES / DESIGN TOKENS (same as all new pages)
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
        img  { display: block; max-width: 100%; }
        a    { text-decoration: none; color: inherit; }
        ul   { list-style: none; }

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
            background-color: #000; border-radius: 50%;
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
           CONTACT HERO SECTION
        ============================================================ */
        #contact-hero-section {
            background-color: var(--color-bg);
            padding: 140px 48px 64px;
        }

        .contact-hero__grid {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            gap: 40px;
            align-items: end;
        }

        .contact-hero__heading {
            font-size: clamp(40px, 6vw, 80px);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.0;
            color: #fff;
            margin-bottom: 16px;
        }

        .contact-hero__subtitle {
            font-size: 15px;
            color: var(--color-text-muted);
            line-height: 1.65;
            max-width: 400px;
        }

        .contact-hero__scroll {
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
        .contact-hero__scroll svg {
            width: 14px; height: 14px;
            stroke: #fff; stroke-width: 2; fill: none;
        }

        /* ============================================================
           CONTACT FORM SECTION
        ============================================================ */
        #contact-form-section {
            padding: 0 48px 80px;
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 580px;
            border-radius: var(--radius-card);
            overflow: hidden;
        }

        /* Left: cinematic image */
        .contact-layout__image {
            background-size: cover;
            background-position: center;
            transition: transform 0.6s ease;
            min-height: 520px;

            /* REPLACE with actual contact image:
               background-image: url('/path/to/contact.jpg'); */
            background-image: linear-gradient(160deg, #1a0d00, #3d2000, #1a0800, #0a0500);
        }

        /* Right: form card */
        .contact-layout__form {
            background-color: var(--color-bg-card);
            padding: 48px 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Form fields */
        .form-fields {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            border-bottom: 1px solid #2e2e2e;
            padding: 20px 0;
        }
        .form-field:first-child { padding-top: 0; }

        .form-field__label {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 10px;
        }

        /* Text inputs & textarea */
        .form-field__input,
        .form-field__select,
        .form-field__textarea {
            background: transparent;
            border: none;
            outline: none;
            font-family: var(--font-family);
            font-size: 15px;
            color: var(--color-text-muted);
            width: 100%;
            resize: none;
        }

        .form-field__input::placeholder,
        .form-field__textarea::placeholder { color: var(--color-text-muted); }

        .form-field__input:focus,
        .form-field__select:focus,
        .form-field__textarea:focus { color: #fff; }

        /* Select dropdown */
        .form-field__select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 24px;
        }
        .form-field__select option { background-color: #1c1c1c; color: #fff; }

        /* Select arrow wrapper */
        .form-field__select-wrap {
            position: relative;
        }
        .form-field__select-arrow {
            position: absolute;
            right: 0; top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }
        .form-field__select-arrow svg {
            width: 16px; height: 16px;
            stroke: var(--color-text-muted); fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* Textarea */
        .form-field__textarea {
            min-height: 120px;
            line-height: 1.6;
        }

        /* Submit button — yellow, full width, pill */
        .form-submit-btn {
            display: block;
            width: 100%;
            background-color: var(--color-accent);
            color: #000;
            font-family: var(--font-family);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-align: center;
            padding: 18px;
            border: none;
            border-radius: var(--radius-btn);
            cursor: pointer;
            margin-top: 32px;
            transition: background-color var(--transition);
        }
        .form-submit-btn:hover { background-color: var(--color-accent-dark); }

        /* ============================================================
           MAP SECTION
        ============================================================ */
        #contact-map-section {
            width: calc(100% - 96px);
            margin: 0 48px 80px;
            border-radius: var(--radius-card);
            overflow: hidden;
            height: 520px;
            background-color: var(--color-bg-card);
        }

        #contact-map-section iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        /* ============================================================
           CONTACT INFO CARDS SECTION
        ============================================================ */
        #contact-info-section {
            padding: 0 48px 80px;
        }

        .contact-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
        }

        /* Info card base */
        .info-card {
            background-color: var(--color-bg-card);
            border-radius: var(--radius-card);
            padding: 36px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .info-card__title {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.01em;
        }

        /* --- Card 1: Contact details --- */
        .contact-details-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .contact-detail-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #2a2a2a;
            font-size: 14px;
            color: var(--color-text-muted);
        }
        .contact-detail-item:first-child { padding-top: 0; }
        .contact-detail-item:last-child  { border-bottom: none; padding-bottom: 0; }

        .contact-detail-item svg {
            width: 16px; height: 16px; flex-shrink: 0;
            stroke: var(--color-text-muted); fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* --- Card 2: Social links --- */
        .social-links-list {
            display: flex;
            flex-direction: column;
        }

        .social-link-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            border-bottom: 1px solid #2a2a2a;
            font-size: 14px;
            color: var(--color-text-muted);
            transition: color var(--transition);
            cursor: pointer;
        }
        .social-link-item:first-child { padding-top: 0; }
        .social-link-item:last-child  { border-bottom: none; padding-bottom: 0; }
        .social-link-item:hover { color: #fff; }

        .social-link-item svg {
            width: 14px; height: 14px;
            stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* --- Card 3: Visit office --- */
        .office-card { padding: 0; overflow: hidden; }

        .office-card__header {
            padding: 36px 36px 24px;
        }

        .office-card__image {
            width: 100%;
            flex: 1;
            min-height: 180px;
            background-size: cover;
            background-position: center;

            /* Placeholder globe/location visual — replace with actual image */
            background-image: radial-gradient(
                ellipse at center bottom,
                #2a2a3d 0%, #1a1a28 40%, #0d0d18 70%, #080810 100%
            );
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .office-card__globe {
            width: 160px; height: 160px;
            border-radius: 50%;
            background: radial-gradient(
                ellipse at 35% 35%,
                #3a3a50 0%,
                #252535 40%,
                #15151f 100%
            );
            box-shadow: 0 0 60px rgba(100,100,200,0.15);
            position: relative;
            overflow: hidden;
        }
        .office-card__globe::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background:
                repeating-linear-gradient(
                    0deg,
                    transparent 0px,
                    transparent 10px,
                    rgba(255,255,255,0.04) 10px,
                    rgba(255,255,255,0.04) 11px
                ),
                repeating-linear-gradient(
                    90deg,
                    transparent 0px,
                    transparent 10px,
                    rgba(255,255,255,0.04) 10px,
                    rgba(255,255,255,0.04) 11px
                );
        }

        /* ============================================================
           FAQ SECTION (same as new-home)
        ============================================================ */
        #faq-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        /* Section header */
        .section-header {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            align-items: start;
            gap: 40px;
            margin-bottom: 56px;
        }
        .section-header__label  { padding-top: 6px; }
        .section-header__title  {
            font-size: clamp(32px, 4vw, 56px);
            font-weight: 700; line-height: 1.1; letter-spacing: -0.02em;
        }
        .section-header__meta   { display:flex; flex-direction:column; align-items:flex-end; gap:16px; }
        .section-header__desc   {
            font-size:14px; color:var(--color-text-muted);
            line-height:1.6; max-width:300px; text-align:right;
        }

        /* FAQ layout */
        .faq-layout {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 60px;
            align-items: start;
        }

        .faq-image {
            aspect-ratio: 1;
            border-radius: var(--radius-card);
            overflow: hidden;
            background-image: linear-gradient(160deg, #0d1a2d, #0a2010, #1a0808);
            background-size: cover; background-position: center;
        }

        .faq-list { display:flex; flex-direction:column; }

        .faq-item { border-top: 1px solid #222; }
        .faq-item:last-child { border-bottom: 1px solid #222; }

        .faq-item__question {
            width: 100%; background: none; border: none; color: #fff;
            font-family: var(--font-family); font-size: 15px; font-weight: 500;
            text-align: left; padding: 22px 0; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            transition: color var(--transition);
        }
        .faq-item__question:hover { color: var(--color-accent); }

        .faq-item__icon {
            flex-shrink: 0;
            width: 20px; height: 20px;
            border: 1px solid #444; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: border-color var(--transition);
        }
        .faq-item__icon svg {
            width: 10px; height: 10px;
            stroke: #fff; fill: none; stroke-width: 2.5;
            stroke-linecap: round; stroke-linejoin: round;
            transition: transform var(--transition);
        }
        .faq-item.open .faq-item__icon { border-color: #fff; }
        .faq-item.open .faq-item__icon svg { transform: rotate(45deg); }

        .faq-item__answer {
            font-size: 14px; color: var(--color-text-muted);
            line-height: 1.7;
            max-height: 0; overflow: hidden;
            transition: max-height 0.35s ease, padding 0.35s ease;
        }
        .faq-item.open .faq-item__answer { max-height: 300px; padding-bottom: 22px; }

        /* ============================================================
           FOOTER SECTION (same as all other pages)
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
            width:100%; max-width:340px; aspect-ratio:4/3;
            border-radius:var(--radius-card); overflow:hidden;
            background-image:linear-gradient(160deg,#0a1520,#102030,#050a10);
            background-size:cover; background-position:center;
        }
        .footer__nav-group { display:flex; flex-direction:column; gap:20px; }
        .footer__nav-title { font-size:15px; font-weight:600; color:#fff; }
        .footer__nav-list  { display:flex; flex-direction:column; gap:12px; }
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
            font-size:clamp(60px,12vw,180px);
            font-weight:700; letter-spacing:-0.04em;
            text-transform:uppercase; color:#fff;
            line-height:1; padding:20px 0 0; overflow:hidden;
        }

        /* ============================================================
           RESPONSIVE — TABLET
        ============================================================ */
        @media (max-width: 1024px) {
            #navbar,
            #contact-hero-section,
            #contact-form-section,
            #contact-info-section,
            #faq-section,
            #footer-section { padding-left: 32px; padding-right: 32px; }

            #contact-map-section { width: calc(100% - 64px); margin-left: 32px; margin-right: 32px; }

            .contact-hero__grid { grid-template-columns: 1fr 1fr; }
            .contact-hero__label { display: none; }

            .contact-info-grid { grid-template-columns: 1fr; }

            .section-header { grid-template-columns: 1fr; }
            .section-header__meta { align-items: flex-start; }
            .section-header__desc { text-align: left; }

            .faq-layout { grid-template-columns: 1fr; }

            .footer__top { grid-template-columns: 1fr 1fr; }
        }

        /* ============================================================
           RESPONSIVE — MOBILE
        ============================================================ */
        @media (max-width: 640px) {
            #navbar { padding: 16px 20px; }

            #contact-hero-section { padding: 120px 20px 48px; }
            #contact-form-section,
            #contact-info-section,
            #faq-section,
            #footer-section { padding-left: 20px; padding-right: 20px; }

            #contact-map-section { width: calc(100% - 40px); margin-left: 20px; margin-right: 20px; height: 320px; }

            .contact-hero__grid { grid-template-columns: 1fr; gap: 20px; }
            .contact-hero__scroll { display: none; }

            .contact-layout { grid-template-columns: 1fr; }
            .contact-layout__image { min-height: 260px; }
            .contact-layout__form { padding: 32px 24px; }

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
     CONTACT HERO SECTION
================================================================ -->
<section id="contact-hero-section">
    <div class="contact-hero__grid">

        <!-- Left: section label -->
        <div>
            <span class="section-label">Contact Us</span>
        </div>

        <!-- Center: heading + subtitle -->
        <div>
            <h1 class="contact-hero__heading">
                {{ $hero['heading'] ?? "Let's Connect" }}
            </h1>
            <p class="contact-hero__subtitle">
                {{ $hero['subtitle'] ?? 'Connect with our team for collaborations, inquiries, and creative opportunities.' }}
            </p>
        </div>

        <!-- Right: scroll down -->
        <div class="contact-hero__scroll">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>

    </div>
</section>


<!-- ================================================================
     CONTACT FORM SECTION
================================================================ -->
<section id="contact-form-section">
    <div class="contact-layout">

        <!-- Left: cinematic image -->
        <div class="contact-layout__image"
            {{-- style="background-image: url('{{ $contact['image_url'] ?? '' }}')" --}}
        ></div>

        <!-- Right: contact form -->
        <div class="contact-layout__form">
            <form method="POST" action="{{ route('contact.submit') }}" class="form-fields">
                @csrf

                {{-- Name field --}}
                <div class="form-field">
                    <label class="form-field__label" for="contact-name">Your name:</label>
                    <input
                        type="text"
                        id="contact-name"
                        name="name"
                        class="form-field__input"
                        placeholder="Jane Smith"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                {{-- Email field --}}
                <div class="form-field">
                    <label class="form-field__label" for="contact-email">Email Address</label>
                    <input
                        type="email"
                        id="contact-email"
                        name="email"
                        class="form-field__input"
                        placeholder="name@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                {{-- Service select --}}
                <div class="form-field">
                    <label class="form-field__label" for="contact-service">Select Services</label>
                    <div class="form-field__select-wrap">
                        <select
                            id="contact-service"
                            name="service"
                            class="form-field__select"
                        >
                            <option value="" disabled selected>Select...</option>
                            @php
                                $serviceOptions = $serviceOptions ?? [
                                    'Video Production',
                                    'Creative Direction',
                                    'Post-Production & Editing',
                                    'Brand Identity & Strategy',
                                    'Other',
                                ];
                            @endphp
                            @foreach($serviceOptions as $option)
                                <option value="{{ $option }}" {{ old('service') === $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-field__select-arrow">
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="4,6 8,10 12,6"/>
                            </svg>
                        </span>
                    </div>
                </div>

                {{-- Message field --}}
                <div class="form-field" style="border-bottom: none;">
                    <label class="form-field__label" for="contact-message">Message</label>
                    <textarea
                        id="contact-message"
                        name="message"
                        class="form-field__textarea"
                        placeholder="Write your message here..."
                        required
                    >{{ old('message') }}</textarea>
                </div>

                {{-- Submit --}}
                <button type="submit" class="form-submit-btn">Submit</button>

            </form>
        </div>

    </div>
</section>


<!-- ================================================================
     MAP SECTION
================================================================ -->
<div id="contact-map-section">
    {{--
        REPLACE the src below with your actual Google Maps embed URL.
        To get one: Google Maps → Share → Embed a map → Copy HTML → grab the src URL.
        Example: https://www.google.com/maps/embed?pb=...
    --}}
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9738.29839684702!2d4.870740!3d52.369416!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c609d4c8e1d893%3A0xb40d500b3a9d6f2f!2sAmsterdam%2C%20Netherlands!5e0!3m2!1sen!2sus!4v1600000000000"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Dream Capture Office Location"
    ></iframe>
</div>


<!-- ================================================================
     CONTACT INFO CARDS SECTION
================================================================ -->
<section id="contact-info-section">
    <div class="contact-info-grid">

        <!-- Card 1: Contact details -->
        <div class="info-card">
            <div class="info-card__title">Contact us</div>
            <ul class="contact-details-list">
                @php
                    $contactDetails = $contactDetails ?? [
                        ['icon' => 'phone',    'value' => '+1 (310) 458-9274'],
                        ['icon' => 'email',    'value' => 'name@email.com'],
                        ['icon' => 'location', 'value' => 'Los Angeles, CA'],
                    ];
                @endphp
                @foreach($contactDetails as $detail)
                    <li class="contact-detail-item">
                        @if($detail['icon'] === 'phone')
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2C3 2 2 2 2 3c0 1 0 4 3 7s6 3 7 3c1 0 1-1 1-1l1-3-3-1-1 1c-1 0-3-1-4-2s-2-3-2-4l1-1L4 2H3z"/>
                            </svg>
                        @elseif($detail['icon'] === 'email')
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="8" cy="8" r="6"/>
                                <path d="M5 6c0 0 1.5 2 3 2s3-2 3-2"/>
                                <line x1="8" y1="8" x2="8" y2="12"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 1C5.8 1 4 2.8 4 5c0 3 4 9 4 9s4-6 4-9c0-2.2-1.8-4-4-4z"/>
                                <circle cx="8" cy="5" r="1.5"/>
                            </svg>
                        @endif
                        {{ $detail['value'] }}
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Card 2: Social links -->
        <div class="info-card">
            <div class="info-card__title">Follow us on</div>
            <ul class="social-links-list">
                @php
                    $infoSocials = $infoSocials ?? [
                        ['name' => 'Dribbble',  'url' => '#'],
                        ['name' => 'Twitter-X', 'url' => '#'],
                        ['name' => 'LinkedIn',  'url' => '#'],
                    ];
                @endphp
                @foreach($infoSocials as $social)
                    <li>
                        <a href="{{ $social['url'] }}" class="social-link-item" target="_blank" rel="noopener noreferrer">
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

        <!-- Card 3: Visit our office -->
        <div class="info-card office-card">
            <div class="office-card__header">
                <div class="info-card__title">Visit our Office</div>
            </div>
            <div class="office-card__image"
                {{-- style="background-image: url('{{ $officeImage ?? '' }}')" --}}
            >
                {{-- CSS globe visual — replace with real office/globe image --}}
                <div class="office-card__globe"></div>
            </div>
        </div>

    </div>
</section>


<!-- ================================================================
     FAQ SECTION
================================================================ -->
<section id="faq-section">

    <div class="section-header">
        <div class="section-label section-header__label">FAQ</div>
        <h2 class="section-header__title">Got Questions?</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $faqIntro ?? 'Find clear answers to common questions about our services, process, and how we bring your ideas to life.' }}
            </p>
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
    </div>

    <div class="faq-layout">
        <!-- Left image -->
        <div class="faq-image"
            {{-- style="background-image: url('{{ $faqImage ?? '' }}')" --}}
        ></div>

        <!-- Right accordion -->
        <div class="faq-list">
            @php
                $faqs = $faqs ?? [
                    ['question' => 'How long does a typical video project take?',    'answer' => 'Most projects are completed within two to three weeks, depending on complexity and client feedback timelines.'],
                    ['question' => 'Do you handle both filming and editing?',         'answer' => 'Yes, we offer end-to-end production services including pre-production planning, on-location filming, and full post-production editing.'],
                    ['question' => 'Can I request revisions after delivery?',         'answer' => 'Absolutely. We include revision rounds in all our packages. Additional rounds can be arranged at a standard rate.'],
                    ['question' => 'What industries do you work with?',              'answer' => 'We work across fashion, automotive, food & beverage, technology, real estate, and live events.'],
                    ['question' => 'Do you provide custom pricing options?',         'answer' => 'Yes, we tailor our pricing to the specific scope and needs of each project. Contact us for a custom quote.'],
                    ['question' => 'How can I get started with Dream Capture?',     'answer' => "Simply reach out via the form above. We'll schedule a discovery call to discuss your project goals and timeline."],
                ];
            @endphp
            @foreach($faqs as $index => $faq)
                <div class="faq-item {{ $index === 0 ? 'open' : '' }}">
                    <button class="faq-item__question" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                        {{ $faq['question'] }}
                        <span class="faq-item__icon">
                            <svg viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
                                <line x1="5" y1="1" x2="5" y2="9"/>
                                <line x1="1" y1="5" x2="9" y2="5"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-item__answer">{{ $faq['answer'] }}</div>
                </div>
            @endforeach
        </div>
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
    /* Navbar scroll */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    /* Nav overlay */
    const navOverlay  = document.getElementById('nav-overlay');
    const menuOpenBtn = document.getElementById('menu-open-btn');
    const navCloseBtn = document.getElementById('nav-close-btn');
    menuOpenBtn.addEventListener('click', () => { navOverlay.classList.add('active'); document.body.style.overflow = 'hidden'; });
    navCloseBtn.addEventListener('click', () => { navOverlay.classList.remove('active'); document.body.style.overflow = ''; });

    /* FAQ accordion */
    document.querySelectorAll('.faq-item__question').forEach(btn => {
        btn.addEventListener('click', () => {
            const item   = btn.closest('.faq-item');
            const isOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(i => {
                i.classList.remove('open');
                i.querySelector('.faq-item__question').setAttribute('aria-expanded', 'false');
            });
            if (!isOpen) {
                item.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>

</body>
</html>
