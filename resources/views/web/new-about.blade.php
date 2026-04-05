<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About Dream Capture - A creative video agency crafting cinematic stories">
    <title>About Us | Dream Capture</title>

    <!-- Google Font: Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           CSS VARIABLES / DESIGN TOKENS (same as new-home)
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
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html { scroll-behavior: smooth; }

        body {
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
           UTILITY — shared with new-home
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
            width: 36px;
            height: 36px;
            background-color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-primary .btn-arrow svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: #fff;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Section header (3-col: label | title | meta+btn) */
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
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }
        .section-header__meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 16px;
        }
        .section-header__desc {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.6;
            max-width: 300px;
            text-align: right;
        }

        /* Arrow SVG shorthand */
        .arrow-svg { fill:none; stroke:#fff; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

        /* ============================================================
           NAVBAR
        ============================================================ */
        #navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 20px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            transition: background-color var(--transition);
        }
        #navbar.scrolled {
            background-color: rgba(0,0,0,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .navbar__logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar__logo-icon {
            width: 32px; height: 32px;
            border: 2px solid #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .navbar__logo-icon svg { width:16px; height:16px; fill:none; stroke:#fff; stroke-width:2; }
        .navbar__logo-text {
            font-size: 20px; font-weight: 700;
            letter-spacing: 0.04em; text-transform: uppercase; color: #fff;
        }

        .navbar__menu-btn {
            display: flex; align-items: center; gap: 12px;
            cursor: pointer; background: none; border: none;
            color: #fff; font-family: var(--font-family);
            font-size: 13px; font-weight: 500;
            letter-spacing: 0.06em; text-transform: uppercase;
        }
        .navbar__menu-lines { display:flex; flex-direction:column; gap:5px; }
        .navbar__menu-lines span { display:block; width:22px; height:2px; background:#fff; }

        /* Full-screen nav overlay */
        #nav-overlay {
            position: fixed; inset: 0; z-index: 999;
            background-color: rgba(0,0,0,0.97);
            display: none; flex-direction: column;
            align-items: center; justify-content: center; gap: 32px;
        }
        #nav-overlay.active { display: flex; }
        .nav-overlay__close {
            position: absolute; top: 24px; right: 48px;
            background: none; border: none;
            color: #fff; font-size: 28px; cursor: pointer;
        }
        .nav-overlay__links { display:flex; flex-direction:column; align-items:center; gap:24px; }
        .nav-overlay__links a {
            font-size: 42px; font-weight: 700;
            letter-spacing: -0.02em; color: #fff;
            text-transform: uppercase; transition: color var(--transition);
        }
        .nav-overlay__links a:hover { color: var(--color-accent); }

        /* ============================================================
           ABOUT HERO SECTION
        ============================================================ */
        #about-hero-section {
            background-color: var(--color-bg);
            padding-top: 120px;         /* clear navbar */
            padding-bottom: 0;
        }

        /* Top text area */
        .about-hero__text-area {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: end;
            gap: 40px;
            padding: 0 48px 48px;
        }

        /* Bottom-left: avatars + trust badge */
        .about-hero__trust {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .about-hero__avatars {
            display: flex;
            align-items: center;
        }
        .about-hero__avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 2px solid #000;
            margin-right: -10px;
            overflow: hidden;
            background-size: cover;
            background-position: center top;
            flex-shrink: 0;
        }
        /* Placeholder avatar colors — replace with <img> tags for real photos */
        .about-hero__avatar--1 { background-color: #8a6a50; z-index: 4; }
        .about-hero__avatar--2 { background-color: #5a7a60; z-index: 3; }
        .about-hero__avatar--3 { background-color: #6a6a8a; z-index: 2; }
        .about-hero__avatar--plus {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 2px solid #000;
            background-color: #333;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: #fff; font-weight: 700;
            margin-right: 0; z-index: 1;
        }

        .about-hero__trust-info {}
        .about-hero__stars {
            display: flex; align-items: center; gap: 2px;
            margin-bottom: 4px;
        }
        .about-hero__star {
            font-size: 14px;
            color: var(--color-accent);
        }
        .about-hero__star--empty { color: #444; }
        .about-hero__trust-label {
            font-size: 12px; color: var(--color-text-muted);
        }

        /* Right side: heading + subtitle */
        .about-hero__heading-area {
            text-align: left;
        }
        .about-hero__heading {
            font-size: clamp(48px, 7vw, 100px);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 1.0;
            color: #fff;
            margin-bottom: 16px;
        }
        .about-hero__subtitle {
            font-size: 16px;
            color: var(--color-text-muted);
            line-height: 1.6;
            max-width: 460px;
        }

        /* Scroll down — sits between text and image */
        .about-hero__scroll-bar {
            display: flex;
            justify-content: flex-end;
            padding: 0 48px 20px;
        }
        .about-hero__scroll-hint {
            font-size: 11px; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            color: #fff;
            display: flex; align-items: center; gap: 8px;
        }
        .about-hero__scroll-hint svg {
            width: 14px; height: 14px;
            stroke: #fff; stroke-width: 2; fill: none;
        }

        /* Large cinematic image */
        #about-hero-image {
            width: calc(100% - 96px);   /* inset from sides */
            margin: 0 48px;
            aspect-ratio: 16/7;
            border-radius: var(--radius-card);
            overflow: hidden;

            /* REPLACE with actual hero image:
               background-image: url('/path/to/about-hero.jpg'); */
            background-image: linear-gradient(160deg, #0a1520, #1a2030, #251510, #3d2010);
            background-size: cover;
            background-position: center;
        }

        /* ============================================================
           STORY / MISSION SECTION
        ============================================================ */
        #story-section {
            padding: 100px 48px;
            background-color: var(--color-bg);
        }

        /* Numbered row: [number] [title] [description] */
        .story-list {
            display: flex;
            flex-direction: column;
        }

        .story-item {
            display: grid;
            grid-template-columns: 180px 1fr 1fr;
            gap: 40px;
            align-items: start;
            padding: 56px 0;
            border-top: 1px solid var(--color-border);
        }
        .story-item:last-of-type { border-bottom: 1px solid var(--color-border); }

        .story-item__number {
            font-size: 14px;
            font-weight: 500;
            color: var(--color-text-muted);
            letter-spacing: 0.04em;
            padding-top: 6px;
        }

        .story-item__title {
            font-size: clamp(26px, 3vw, 40px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: #fff;
        }

        .story-item__text {
            font-size: 15px;
            color: var(--color-text-muted);
            line-height: 1.75;
        }

        /* 2-column image grid below story items */
        .story-images {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 60px;
        }

        .story-image {
            aspect-ratio: 4/3;
            border-radius: var(--radius-card);
            overflow: hidden;

            /* REPLACE with actual image:
               background-image: url('/path/to/story-image.jpg'); */
            background-size: cover;
            background-position: center;
        }
        .story-image--1 {
            background-image: linear-gradient(160deg, #251508, #4d2a10, #1a0d05);
        }
        .story-image--2 {
            background-image: linear-gradient(160deg, #081525, #102240, #04080f);
        }

        /* ============================================================
           TEAM SECTION
        ============================================================ */
        #team-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        /* 2-column grid of team cards */
        .team-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .team-card {
            display: grid;
            grid-template-columns: 200px 1fr;
            background-color: var(--color-bg-card);
            border-radius: var(--radius-card);
            overflow: hidden;
            transition: background-color var(--transition);
        }
        .team-card:hover { background-color: #222; }

        .team-card__photo {
            /* REPLACE with actual team member photo:
               background-image: url('/path/to/member.jpg'); */
            background-size: cover;
            background-position: center top;
        }
        /* Placeholder colors — replace with real images */
        .team-card__photo--1 { background-image: linear-gradient(170deg, #c0b090, #d8c8a8, #a09070); }
        .team-card__photo--2 { background-image: linear-gradient(170deg, #b0b8c0, #c8d0d8, #9098a0); }
        .team-card__photo--3 { background-image: linear-gradient(170deg, #b0a890, #c8c0a8, #908870); }
        .team-card__photo--4 { background-image: linear-gradient(170deg, #c09070, #d8a888, #a07050); }

        .team-card__body {
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .team-card__name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #fff;
            margin-bottom: 6px;
        }

        .team-card__role {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        /* Social icons row */
        .team-card__socials {
            display: flex;
            gap: 8px;
            margin-top: 24px;
        }

        .team-card__social-btn {
            width: 36px; height: 36px;
            border: 1px solid #333;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            color: var(--color-text-muted);
            transition: border-color var(--transition), color var(--transition);
            cursor: pointer;
        }
        .team-card__social-btn:hover { border-color: #fff; color: #fff; }
        .team-card__social-btn svg {
            width: 14px; height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ============================================================
           SHOWREEL / VIDEO SECTION
        ============================================================ */
        #showreel-section {
            /* Full-width cinematic image or video banner */
            width: 100%;
            aspect-ratio: 16/7;
            position: relative;
            overflow: hidden;

            /* REPLACE with actual showreel image or use <video> tag:
               background-image: url('/path/to/showreel.jpg'); */
            background-image: linear-gradient(160deg, #2d1500, #1a0c00, #3d2010, #1a1008);
            background-size: cover;
            background-position: center;
        }

        /* Optional: subtle dark overlay */
        #showreel-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.15);
        }

        /* If you want a play button overlay in the center */
        .showreel__play-btn {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            width: 68px; height: 68px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: background var(--transition);
            backdrop-filter: blur(6px);
        }
        .showreel__play-btn:hover { background: rgba(255,255,255,0.25); }
        .showreel__play-btn svg {
            width: 22px; height: 22px;
            fill: #fff;
            margin-left: 3px;
        }

        /* ============================================================
           AWARDS & RECOGNITIONS SECTION
        ============================================================ */
        #awards-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        /* Awards table */
        .awards-table {
            width: 100%;
            margin-top: 20px;
        }

        /* Table header row */
        .awards-table__header {
            display: grid;
            grid-template-columns: 1fr 1.8fr 120px;
            gap: 40px;
            padding-bottom: 16px;
        }
        .awards-table__header-cell {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.06em;
            color: var(--color-text-muted);
        }
        .awards-table__header-cell--right { text-align: right; }

        /* Each award row */
        .awards-table__row {
            display: grid;
            grid-template-columns: 1fr 1.8fr 120px;
            gap: 40px;
            align-items: start;
            padding: 32px 0;
            border-top: 1px solid var(--color-border);
            transition: background-color var(--transition);
        }
        .awards-table__row:hover {
            background-color: rgba(255,255,255,0.02);
        }
        .awards-table__row:last-child { border-bottom: 1px solid var(--color-border); }

        .awards-table__name {
            font-size: clamp(18px, 2vw, 26px);
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #fff;
            line-height: 1.2;
        }

        .awards-table__desc {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.7;
        }

        .awards-table__year {
            font-size: 14px;
            color: var(--color-text-muted);
            text-align: right;
            padding-top: 4px;
        }

        /* ============================================================
           FOOTER SECTION (same as new-home)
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
            width: 100%; max-width: 340px;
            aspect-ratio: 4/3;
            border-radius: var(--radius-card);
            overflow: hidden;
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
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 0; border-bottom: 1px solid #1e1e1e;
            font-size: 14px; color: var(--color-text-muted);
            transition: color var(--transition); cursor: pointer;
        }
        .footer__social-item:hover { color: #fff; }
        .footer__social-item svg { width:14px; height:14px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; }

        .footer__brand-name {
            text-align: center;
            font-size: clamp(60px, 12vw, 180px);
            font-weight: 700; letter-spacing: -0.04em;
            text-transform: uppercase; color: #fff;
            line-height: 1; padding: 20px 0 0;
            overflow: hidden;
        }

        /* ============================================================
           RESPONSIVE — TABLET (max 1024px)
        ============================================================ */
        @media (max-width: 1024px) {
            #navbar,
            .about-hero__text-area,
            .about-hero__scroll-bar,
            #story-section,
            #team-section,
            #awards-section,
            #footer-section { padding-left: 32px; padding-right: 32px; }

            #about-hero-image { width: calc(100% - 64px); margin: 0 32px; }

            .about-hero__text-area { grid-template-columns: 1fr; }
            .about-hero__heading-area { order: -1; }

            .section-header { grid-template-columns: 1fr; }
            .section-header__meta { align-items: flex-start; }
            .section-header__desc { text-align: left; }

            .story-item { grid-template-columns: 120px 1fr 1fr; }

            .awards-table__header,
            .awards-table__row { grid-template-columns: 1fr 1.4fr 80px; gap: 24px; }

            .footer__top { grid-template-columns: 1fr 1fr; }
        }

        /* ============================================================
           RESPONSIVE — MOBILE (max 640px)
        ============================================================ */
        @media (max-width: 640px) {
            #navbar { padding: 16px 20px; }

            .about-hero__text-area,
            .about-hero__scroll-bar { padding-left: 20px; padding-right: 20px; }
            #about-hero-image { width: calc(100% - 40px); margin: 0 20px; }

            #story-section,
            #team-section,
            #awards-section,
            #footer-section { padding: 70px 20px; }

            .story-item {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 36px 0;
            }

            .story-images { grid-template-columns: 1fr; }

            .team-grid { grid-template-columns: 1fr; }

            .team-card { grid-template-columns: 140px 1fr; }

            .awards-table__header { display: none; }
            .awards-table__row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .awards-table__year { text-align: left; }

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
     ABOUT HERO SECTION
================================================================ -->
<section id="about-hero-section">

    <!-- Top area: trust badge left, heading right -->
    <div class="about-hero__text-area">

        <!-- Left: avatar cluster + star rating + label -->
        <div class="about-hero__trust">
            <div class="about-hero__avatars">
                <div class="about-hero__avatar about-hero__avatar--1"
                    {{-- style="background-image: url('{{ $hero['avatar1'] ?? '' }}')" --}}
                ></div>
                <div class="about-hero__avatar about-hero__avatar--2"
                    {{-- style="background-image: url('{{ $hero['avatar2'] ?? '' }}')" --}}
                ></div>
                <div class="about-hero__avatar about-hero__avatar--3"
                    {{-- style="background-image: url('{{ $hero['avatar3'] ?? '' }}')" --}}
                ></div>
                <div class="about-hero__avatar--plus">+</div>
            </div>
            <div class="about-hero__trust-info">
                <div class="about-hero__stars">
                    <span class="about-hero__star">★</span>
                    <span class="about-hero__star">★</span>
                    <span class="about-hero__star">★</span>
                    <span class="about-hero__star">★</span>
                    <span class="about-hero__star about-hero__star--empty">★</span>
                </div>
                <div class="about-hero__trust-label">
                    {{ $hero['trust_label'] ?? 'Trusted by industry leaders' }}
                </div>
            </div>
        </div>

        <!-- Right: heading + subtitle -->
        <div class="about-hero__heading-area">
            <h1 class="about-hero__heading">
                {{ $hero['heading'] ?? 'About us' }}
            </h1>
            <p class="about-hero__subtitle">
                {{ $hero['subtitle'] ?? "We're a creative video agency crafting stories that inspire, engage, & elevate brands globally." }}
            </p>
        </div>
    </div>

    <!-- Scroll hint -->
    <div class="about-hero__scroll-bar">
        <div class="about-hero__scroll-hint">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>
    </div>

</section>

<!-- Large cinematic image below hero text -->
<div id="about-hero-image"
    {{-- style="background-image: url('{{ $hero['image_url'] ?? '' }}')" --}}
></div>


<!-- ================================================================
     STORY / MISSION SECTION
================================================================ -->
<section id="story-section">

    {{-- Story items — dynamic from controller --}}
    @php
        $storyItems = $storyItems ?? [
            [
                'number'      => '001.',
                'title'       => 'Our Story',
                'description' => 'Dream Capture began with a simple yet powerful vision — to transform creative ideas into cinematic stories that inspire and connect people everywhere. From our humble beginnings as a small, passionate production team, we\'ve grown into a full-scale creative agency trusted by global brands. Today, we continue crafting visuals that spark emotion, build connection, and elevate every story we tell.',
            ],
            [
                'number'      => '002.',
                'title'       => 'Our Mission',
                'description' => 'Our mission is to deliver powerful, emotion-driven videos that deeply engage audiences, strengthen brands, and create lasting impressions. We believe every story deserves to be told with passion, precision, and creativity — transforming ideas into visuals that inspire, connect, and endure. At Dream Capture, we turn every client\'s vision into an unforgettable cinematic experience that truly stands out.',
            ],
        ];
    @endphp

    <div class="story-list">
        @foreach($storyItems as $item)
            <div class="story-item">
                <div class="story-item__number">{{ $item['number'] }}</div>
                <h2 class="story-item__title">{{ $item['title'] }}</h2>
                <p class="story-item__text">{{ $item['description'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- 2-column image grid — dynamic from controller --}}
    <div class="story-images">
        <div class="story-image story-image--1"
            {{-- style="background-image: url('{{ $storyImages[0] ?? '' }}')" --}}
        ></div>
        <div class="story-image story-image--2"
            {{-- style="background-image: url('{{ $storyImages[1] ?? '' }}')" --}}
        ></div>
    </div>

</section>


<!-- ================================================================
     TEAM SECTION
================================================================ -->
<section id="team-section">

    <div class="section-header">
        <div class="section-label section-header__label">Our Team</div>
        <h2 class="section-header__title">The Creative Team</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $teamIntro ?? 'Meet the talented creatives behind Dream Capture, dedicated to crafting exceptional visuals & bringing every story to life.' }}
            </p>
            <a href="/contact" class="btn-primary">
                Join Our Team
                <span class="btn-arrow">
                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <line x1="2" y1="12" x2="12" y2="2"/>
                        <polyline points="5,2 12,2 12,9"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>

    {{-- Team grid — dynamic from controller --}}
    <div class="team-grid">
        @php
            $team = $team ?? [
                [
                    'name'       => 'Liam Carter',
                    'role'       => 'Creative Director',
                    'photo_class'=> 'team-card__photo--1',
                    'socials'    => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
                ],
                [
                    'name'       => 'Noah Reed',
                    'role'       => 'Senior Videographer',
                    'photo_class'=> 'team-card__photo--2',
                    'socials'    => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
                ],
                [
                    'name'       => 'Ethan Brooks',
                    'role'       => 'Post-Production Lead',
                    'photo_class'=> 'team-card__photo--3',
                    'socials'    => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
                ],
                [
                    'name'       => 'Ryan Cole',
                    'role'       => 'Visual Effects Artist',
                    'photo_class'=> 'team-card__photo--4',
                    'socials'    => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
                ],
            ];
        @endphp

        @foreach($team as $member)
            <div class="team-card">
                <div class="team-card__photo {{ $member['photo_class'] }}"
                    {{-- style="background-image: url('{{ $member['photo_url'] ?? '' }}')" --}}
                ></div>
                <div class="team-card__body">
                    <div>
                        <h3 class="team-card__name">{{ $member['name'] }}</h3>
                        <p class="team-card__role">{{ $member['role'] }}</p>
                    </div>
                    <div class="team-card__socials">
                        <!-- X / Twitter -->
                        <a href="{{ $member['socials']['twitter'] }}" class="team-card__social-btn" target="_blank" rel="noopener" aria-label="Twitter">
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 1l5 5.5L1 13h2l3.5-4 3.5 4H13L8 7l5-6h-2L8 5 4.5 1H1z"/>
                            </svg>
                        </a>
                        <!-- Dribbble -->
                        <a href="{{ $member['socials']['dribbble'] }}" class="team-card__social-btn" target="_blank" rel="noopener" aria-label="Dribbble">
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="7" cy="7" r="6"/>
                                <path d="M1.5 4.5c1.5 1 3.5 1.5 5.5 1.5s4-.5 5.5-1.5"/>
                                <path d="M4 1.5c1 2 1.5 4.5 1.5 7"/>
                                <path d="M10 1.5c-1 2-1.5 4.5-1.5 7"/>
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="{{ $member['socials']['instagram'] }}" class="team-card__social-btn" target="_blank" rel="noopener" aria-label="Instagram">
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <rect x="1" y="1" width="12" height="12" rx="3"/>
                                <circle cx="7" cy="7" r="3"/>
                                <circle cx="10.5" cy="3.5" r="0.5" fill="currentColor" stroke="none"/>
                            </svg>
                        </a>
                        <!-- LinkedIn -->
                        <a href="{{ $member['socials']['linkedin'] }}" class="team-card__social-btn" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <rect x="1" y="1" width="12" height="12" rx="2"/>
                                <line x1="4" y1="5.5" x2="4" y2="10"/>
                                <line x1="4" y1="3.5" x2="4" y2="4"/>
                                <path d="M7 5.5v4.5M7 7.5c0-1 .8-2 2-2s2 1 2 2V10"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</section>


<!-- ================================================================
     SHOWREEL / VIDEO SECTION
================================================================ -->
<div id="showreel-section"
    {{-- style="background-image: url('{{ $showreel['image_url'] ?? '' }}')" --}}
>
    {{-- Optional: wrap in <a> or add JS to open video modal --}}
    <button class="showreel__play-btn" aria-label="Play showreel">
        <svg viewBox="0 0 22 22" xmlns="http://www.w3.org/2000/svg">
            <polygon points="5,2 20,11 5,20"/>
        </svg>
    </button>
</div>


<!-- ================================================================
     AWARDS & RECOGNITIONS SECTION
================================================================ -->
<section id="awards-section">

    <div class="section-header">
        <div class="section-label section-header__label">Awards &amp; Recognitions</div>
        <h2 class="section-header__title">Our Achievements</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $awardsIntro ?? 'Proudly recognized for creativity, innovation, and excellence in delivering outstanding video experiences.' }}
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

    {{-- Awards table — dynamic from controller --}}
    <div class="awards-table">
        <!-- Header row -->
        <div class="awards-table__header">
            <div class="awards-table__header-cell">Awwwards:</div>
            <div class="awards-table__header-cell">Description:</div>
            <div class="awards-table__header-cell awards-table__header-cell--right">Year:</div>
        </div>

        @php
            $awards = $awards ?? [
                [
                    'name'        => 'Best Creative Video Agency',
                    'description' => 'Recognized for producing visually stunning, story-driven videos that inspire audiences and set new creative standards in modern cinematic production.',
                    'year'        => '2025',
                ],
                [
                    'name'        => 'Excellence in Cinematic Production',
                    'description' => 'Awarded for exceptional craftsmanship, direction, and storytelling that blend creativity and precision to deliver unforgettable cinematic brand experiences.',
                    'year'        => '2024',
                ],
                [
                    'name'        => 'Innovation in Visual Storytelling',
                    'description' => 'Honored for redefining visual storytelling through innovative ideas, artistic direction, and emotional depth that connect audiences with every frame.',
                    'year'        => '2023',
                ],
                [
                    'name'        => 'Outstanding Brand Film Award',
                    'description' => 'Celebrated for creating meaningful brand films that combine authenticity, creativity, and emotion to elevate brand presence and audience connection.',
                    'year'        => '2022',
                ],
                [
                    'name'        => 'Best Editing & Post-Production',
                    'description' => 'Recognized for seamless editing, cinematic transitions, and precise post-production work that consistently elevates the quality of every project.',
                    'year'        => '2021',
                ],
            ];
        @endphp

        @foreach($awards as $award)
            <div class="awards-table__row">
                <div class="awards-table__name">{{ $award['name'] }}</div>
                <div class="awards-table__desc">{{ $award['description'] }}</div>
                <div class="awards-table__year">{{ $award['year'] }}</div>
            </div>
        @endforeach
    </div>

</section>


<!-- ================================================================
     FOOTER SECTION (same as new-home)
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
