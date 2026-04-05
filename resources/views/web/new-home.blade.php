<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dream Capture - Create cinematic visuals that captivate every audience">
    <title>Dream Capture | Cinematic Visuals</title>

    <!-- Google Font: Space Grotesk (closest to design) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           CSS VARIABLES / DESIGN TOKENS
        ============================================================ */
        :root {
            --color-bg:          #000000;
            --color-bg-card:     #1a1a1a;
            --color-bg-card-alt: #141414;
            --color-text:        #ffffff;
            --color-text-muted:  #888888;
            --color-accent:      #EBB000;
            --color-accent-dark: #c99400;
            --color-border:      #2a2a2a;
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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.5;
            overflow-x: hidden;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ============================================================
           UTILITY CLASSES
        ============================================================ */
        .section-label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-text-muted);
        }

        /* Yellow pill button with arrow */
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

        .btn-primary:hover {
            background-color: var(--color-accent-dark);
        }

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

        /* Arrow SVG icon inline helper */
        .arrow-icon {
            display: inline-block;
        }

        /* ============================================================
           NAVBAR SECTION
        ============================================================ */
        #navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            transition: background-color var(--transition);
        }

        #navbar.scrolled {
            background-color: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* --- Logo --- */
        .navbar__logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar__logo-icon {
            width: 32px;
            height: 32px;
            border: 2px solid #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar__logo-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: #fff;
            stroke-width: 2;
        }

        .navbar__logo-text {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #fff;
        }

        /* --- Menu Button --- */
        .navbar__menu-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            background: none;
            border: none;
            color: #fff;
            font-family: var(--font-family);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .navbar__menu-lines {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .navbar__menu-lines span {
            display: block;
            width: 22px;
            height: 2px;
            background-color: #fff;
            transition: var(--transition);
        }

        /* --- Navbar Close Button (visible when menu is open) --- */
        .navbar__close-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 32px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1001;
            padding: 0;
        }

        /* --- Full-screen nav overlay --- */
        #nav-overlay {
            position: fixed;
            inset: 0;
            z-index: 999;
            background-color: rgba(0, 0, 0, 0.97);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 32px;
        }

        #nav-overlay.active {
            display: flex;
        }

        .nav-overlay__close {
            position: absolute;
            top: 24px;
            right: 40px;
            background: none;
            border: none;
            color: #fff;
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
        }

        .nav-overlay__links {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
        }

        .nav-overlay__links a {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #fff;
            text-transform: uppercase;
            transition: color var(--transition);
        }

        .nav-overlay__links a:hover {
            color: var(--color-accent);
        }

        /* ============================================================
           HERO SECTION
        ============================================================ */
        #hero-section {
            position: relative;
            width: 100%;
            height: 100vh;
            min-height: 600px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 48px 48px 40px;

            /* REPLACE with actual hero image:
               background-image: url('/path/to/hero-image.jpg'); */
            background-image: linear-gradient(
                135deg,
                #0a1628 0%,
                #0d1f3c 25%,
                #1a0a00 60%,
                #2d1200 100%
            );
            background-size: cover;
            background-position: center;
        }

        /* Dark overlay for readability */
        #hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to right,
                rgba(0,0,0,0.55) 0%,
                rgba(0,0,0,0.15) 60%,
                rgba(0,0,0,0.05) 100%
            );
            z-index: 1;
        }

        .hero__content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            max-width: 580px;
        }

        .hero__heading {
            font-size: clamp(38px, 5vw, 68px);
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #fff;
            margin-bottom: 32px;
        }

        .hero__scroll-hint {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hero__scroll-hint svg {
            width: 14px;
            height: 14px;
            stroke: #fff;
            stroke-width: 2;
            fill: none;
        }

        /* Thumbnail floating card bottom-right */
        .hero__thumbnail {
            position: absolute;
            bottom: 40px;
            right: 48px;
            z-index: 2;
            width: 260px;
            height: 195px;
            border-radius: 6px;
            overflow: hidden;

            /* REPLACE with actual thumbnail image:
               background-image: url('/path/to/hero-thumbnail.jpg'); */
            background-image: linear-gradient(135deg, #c8a080, #e8c8a0);
            background-size: cover;
            background-position: center;
        }

        .hero__thumbnail-play {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 14px;
            background: rgba(0,0,0,0.2);
        }

        .hero__thumbnail-play-btn {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero__thumbnail-play-btn svg {
            width: 12px;
            height: 12px;
            fill: #000;
            margin-left: 2px;
        }

        /* ============================================================
           INTRO SECTION
        ============================================================ */
        #intro-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        .intro__top {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 40px;
            margin-bottom: 64px;
        }

        .intro__heading {
            font-size: clamp(28px, 3.5vw, 48px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #fff;
            margin-bottom: 32px;
        }

        .intro__logos-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background-color: var(--color-border);
            border: 1px solid var(--color-border);
        }

        .intro__logo-cell {
            background-color: #1c1c1c;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 20px;
            min-height: 90px;
        }

        .intro__logo-cell-text {
            font-size: 13px;
            font-weight: 600;
            color: #888;
            letter-spacing: 0.04em;
        }

        /* Dynamic: logos will be injected from Laravel data */

        /* ============================================================
           FEATURED WORK SECTION
        ============================================================ */
        #featured-work-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        .section-header {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            align-items: start;
            gap: 40px;
            margin-bottom: 56px;
        }

        .section-header__label {
            padding-top: 6px;
        }

        .section-header__title {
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

        /* Projects grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .project-card {
            position: relative;
            border-radius: var(--radius-card);
            overflow: hidden;
            aspect-ratio: 3/4;
            cursor: pointer;
            display: block;
        }

        .project-card__image {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform 0.5s ease;

            /* Placeholder gradient — REPLACE with real project image:
               background-image: url('/path/to/project.jpg'); */
            background-image: linear-gradient(160deg, #1a1200, #3d2800, #1a0800);
        }

        .project-card:hover .project-card__image {
            transform: scale(1.04);
        }

        .project-card__overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 55%);
            z-index: 1;
        }

        .project-card__info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 2;
            padding: 20px;
        }

        .project-card__title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #fff;
            margin-bottom: 10px;
        }

        .project-card__meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .project-card__tag {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.04em;
            color: #fff;
            background-color: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 100px;
        }

        .project-card__date {
            font-size: 11px;
            color: rgba(255,255,255,0.7);
            background-color: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            padding: 5px 12px;
            border-radius: 100px;
        }

        /* Individual project card background colors (replace with real images) */
        .project-card--1 .project-card__image {
            background-image: linear-gradient(160deg, #2d1a0a, #5c3010, #1a0a00);
        }
        .project-card--2 .project-card__image {
            background-image: linear-gradient(160deg, #0a1a2d, #102040, #050f1a);
        }
        .project-card--3 .project-card__image {
            background-image: linear-gradient(160deg, #2d0a0a, #500f0f, #200000);
        }
        .project-card--4 .project-card__image {
            background-image: linear-gradient(160deg, #0a2d1a, #104020, #001a08);
        }
        .project-card--5 .project-card__image {
            background-image: linear-gradient(160deg, #1a0a2d, #301050, #0a0018);
        }
        .project-card--6 .project-card__image {
            background-image: linear-gradient(160deg, #2d2a0a, #504800, #201e00);
        }

        /* ============================================================
           AGENCY SECTION (full-screen centered)
        ============================================================ */
        #agency-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 48px;
            overflow: hidden;

            /* REPLACE with actual agency bg image:
               background-image: url('/path/to/agency-bg.jpg'); */
            background-image: linear-gradient(135deg, #3d1a00, #7a3000, #2d1000, #1a0800);
            background-size: cover;
            background-position: center;
        }

        #agency-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1;
        }

        .agency__content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            max-width: 820px;
        }

        .agency__brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .agency__brand-icon {
            width: 28px;
            height: 28px;
            border: 2px solid rgba(255,255,255,0.7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .agency__brand-icon svg {
            width: 12px;
            height: 12px;
            stroke: rgba(255,255,255,0.7);
            fill: none;
            stroke-width: 2;
        }

        .agency__brand-name {
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: rgba(255,255,255,0.8);
            text-transform: uppercase;
        }

        .agency__heading {
            font-size: clamp(30px, 4.5vw, 58px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: #fff;
        }

        /* ============================================================
           SERVICES SECTION
        ============================================================ */
        #services-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        /* Services list — each service is a row */
        .services-list {
            display: flex;
            flex-direction: column;
            gap: 80px;
            margin-top: 60px;
        }

        .service-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        /* Alternate: odd items have image right */
        .service-item--reverse {
            direction: rtl;
        }

        .service-item--reverse > * {
            direction: ltr;
        }

        .service-item__image {
            aspect-ratio: 4/3;
            border-radius: var(--radius-card);
            overflow: hidden;

            /* REPLACE with actual service image:
               background-image: url('/path/to/service.jpg'); */
            background-image: linear-gradient(160deg, #0d1a2d, #1a2d40, #080f1a);
            background-size: cover;
            background-position: center;
        }

        .service-item--1 .service-item__image {
            background-image: linear-gradient(160deg, #0a1a10, #10401a, #050f08);
        }
        .service-item--2 .service-item__image {
            background-image: linear-gradient(160deg, #0a0a1a, #101030, #050508);
        }
        .service-item--3 .service-item__image {
            background-image: linear-gradient(160deg, #1a0a0a, #401010, #0f0505);
        }

        .service-item__body {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .service-item__title {
            font-size: clamp(28px, 3vw, 44px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .service-item__desc {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.7;
            max-width: 400px;
        }

        .service-item__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .service-item__tag {
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            background-color: #2a2a2a;
            border: 1px solid #333;
            padding: 7px 16px;
            border-radius: 100px;
        }

        /* ============================================================
           WHY CHOOSE US SECTION
        ============================================================ */
        #why-us-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        /* Bento grid */
        .why-us-bento {
            display: grid;
            grid-template-columns: 1fr 1.4fr 1fr;
            grid-template-rows: 320px 320px;
            gap: 12px;
            margin-top: 56px;
        }

        .bento-cell {
            border-radius: var(--radius-card);
            overflow: hidden;
            position: relative;
        }

        /* Cell backgrounds */
        .bento-cell--image {
            background-size: cover;
            background-position: center;
        }

        .bento-cell--dark {
            background-color: #1a1a1a;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 30px;
        }

        /* Bento cell layout */
        .bento-cell--1 {
            /* large portrait left */
            background-image: linear-gradient(135deg, #3d0a0a, #800d0d, #2d0808);
            background-size: cover;
        }
        .bento-cell--2 {
            /* center text card - turnaround */
        }
        .bento-cell--2 .bento-cell__clock {
            width: 100px;
            height: 100px;
            border: 2px solid #444;
            border-radius: 50%;
            margin: 0 auto 20px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .bento-cell--2 .bento-cell__clock::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            width: 2px;
            height: 30px;
            background: #555;
            transform-origin: bottom center;
            transform: translateX(-50%);
        }

        .bento-cell--3 {
            /* right portrait */
            background-image: linear-gradient(135deg, #0a1a10, #102d1a, #050f08);
            background-size: cover;
        }

        .bento-cell--4 {
            /* bottom-left large image */
            background-image: linear-gradient(135deg, #1a0808, #3d1010, #0f0505);
            background-size: cover;
        }

        .bento-cell--5 {
            /* bottom-center — online card */
            background-color: #141414;
            padding: 28px;
        }

        .bento-cell--6 {
            /* bottom-right — quote card */
            background-color: #0a0a0a;
            padding: 28px;
        }

        .bento-cell__heading {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .bento-cell__brand-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            position: absolute;
            bottom: 20px;
            left: 20px;
        }

        .online-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #4ade80;
            margin-bottom: 16px;
        }

        .online-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #4ade80;
            display: inline-block;
        }

        .quote-text {
            font-size: 13px;
            color: var(--color-text-muted);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .quote-author {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }

        .quote-title {
            font-size: 12px;
            color: var(--color-text-muted);
        }

        /* ============================================================
           TESTIMONIALS SECTION
        ============================================================ */
        #testimonials-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        .testimonials-slider {
            margin-top: 56px;
            position: relative;
        }

        .testimonial-card {
            display: none;
            border: 1px solid #222;
            border-radius: var(--radius-card);
            overflow: hidden;
        }

        .testimonial-card.active {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
        }

        .testimonial-card__photo {
            aspect-ratio: 3/4;
            background-size: cover;
            background-position: center top;

            /* REPLACE with actual client photo:
               background-image: url('/path/to/client.jpg'); */
            background-image: linear-gradient(170deg, #c8b090, #e8d0b0, #a08060);
        }

        .testimonial-card__photo--1 {
            background-image: linear-gradient(170deg, #c8b090, #ddc8a8, #b09878);
        }
        .testimonial-card__photo--2 {
            background-image: linear-gradient(170deg, #8090c8, #a0b0e0, #607090);
        }
        .testimonial-card__photo--3 {
            background-image: linear-gradient(170deg, #c89080, #e0b0a0, #a07060);
        }

        .testimonial-card__body {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .testimonial-card__metric {
            font-size: clamp(56px, 8vw, 96px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #fff;
        }

        .testimonial-card__metric-label {
            font-size: 13px;
            color: var(--color-text-muted);
            margin-top: 6px;
            margin-bottom: 28px;
        }

        .testimonial-card__quote {
            font-size: 16px;
            line-height: 1.7;
            color: var(--color-text-muted);
            flex: 1;
        }

        .testimonial-card__footer {
            margin-top: 48px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
        }

        .testimonial-card__author-name {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        .testimonial-card__author-role {
            font-size: 13px;
            color: var(--color-text-muted);
        }

        .testimonial-card__nav {
            display: flex;
            gap: 8px;
        }

        .testimonial-card__nav-btn {
            width: 42px;
            height: 42px;
            border: 1px solid #333;
            border-radius: 50%;
            background: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color var(--transition);
        }

        .testimonial-card__nav-btn:hover {
            border-color: #666;
        }

        .testimonial-card__nav-btn svg {
            width: 16px;
            height: 16px;
            stroke: #fff;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ============================================================
           FAQ SECTION
        ============================================================ */
        #faq-section {
            background-color: var(--color-bg);
            padding: 100px 48px;
        }

        .faq-layout {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 60px;
            margin-top: 56px;
            align-items: start;
        }

        .faq-image {
            aspect-ratio: 1;
            border-radius: var(--radius-card);
            overflow: hidden;

            /* REPLACE with actual faq image:
               background-image: url('/path/to/faq.jpg'); */
            background-image: linear-gradient(160deg, #0d1a2d, #0a2010, #1a0808);
            background-size: cover;
            background-position: center;
        }

        .faq-list {
            display: flex;
            flex-direction: column;
        }

        .faq-item {
            border-top: 1px solid #222;
        }

        .faq-item:last-child {
            border-bottom: 1px solid #222;
        }

        .faq-item__question {
            width: 100%;
            background: none;
            border: none;
            color: #fff;
            font-family: var(--font-family);
            font-size: 15px;
            font-weight: 500;
            text-align: left;
            padding: 22px 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: color var(--transition);
        }

        .faq-item__question:hover {
            color: var(--color-accent);
        }

        .faq-item__icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            border: 1px solid #444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color var(--transition), transform var(--transition);
        }

        .faq-item__icon svg {
            width: 10px;
            height: 10px;
            stroke: #fff;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform var(--transition);
        }

        .faq-item.open .faq-item__icon {
            border-color: #fff;
        }

        .faq-item.open .faq-item__icon svg {
            transform: rotate(45deg);
        }

        .faq-item__answer {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.7;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease, padding 0.35s ease;
        }

        .faq-item.open .faq-item__answer {
            max-height: 300px;
            padding-bottom: 22px;
        }

        /* ============================================================
           CTA SECTION
        ============================================================ */
        #cta-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 48px;
            overflow: hidden;

            /* REPLACE with actual cta bg image:
               background-image: url('/path/to/cta-bg.jpg'); */
            background-image: linear-gradient(160deg, #1a0a00, #3d1500, #2d0f00, #100800);
            background-size: cover;
            background-position: center;
        }

        #cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1;
        }

        .cta__content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            max-width: 900px;
        }

        .cta__label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.7);
        }

        .cta__heading {
            font-size: clamp(30px, 4.5vw, 60px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: #fff;
        }

        /* ============================================================
           FOOTER SECTION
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
            width: 100%;
            max-width: 340px;
            aspect-ratio: 4/3;
            border-radius: var(--radius-card);
            overflow: hidden;

            /* REPLACE with actual footer image:
               background-image: url('/path/to/footer.jpg'); */
            background-image: linear-gradient(160deg, #0a1520, #102030, #050a10);
            background-size: cover;
            background-position: center;
        }

        .footer__nav-group {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .footer__nav-title {
            font-size: 15px;
            font-weight: 600;
            color: #fff;
        }

        .footer__nav-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer__nav-list a {
            font-size: 14px;
            color: var(--color-text-muted);
            transition: color var(--transition);
        }

        .footer__nav-list a:hover {
            color: #fff;
        }

        /* Social links with arrow */
        .footer__social-list {
            display: flex;
            flex-direction: column;
        }

        .footer__social-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #1e1e1e;
            font-size: 14px;
            color: var(--color-text-muted);
            transition: color var(--transition);
            cursor: pointer;
        }

        .footer__social-item:hover {
            color: #fff;
        }

        .footer__social-item svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* Big brand name at the bottom */
        .footer__brand-name {
            text-align: center;
            font-size: clamp(60px, 12vw, 180px);
            font-weight: 700;
            letter-spacing: -0.04em;
            text-transform: uppercase;
            color: #fff;
            line-height: 1;
            padding: 20px 0 0;
            overflow: hidden;
        }

        /* ============================================================
           RESPONSIVE — TABLET (max 1024px)
        ============================================================ */
        @media (max-width: 1024px) {
            #navbar,
            #hero-section,
            #intro-section,
            #featured-work-section,
            #agency-section,
            #services-section,
            #why-us-section,
            #testimonials-section,
            #faq-section,
            #cta-section,
            #footer-section {
                padding-left: 32px;
                padding-right: 32px;
            }

            .intro__top {
                grid-template-columns: 1fr;
            }

            .intro__logos-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-header {
                grid-template-columns: 1fr;
            }

            .section-header__meta {
                align-items: flex-start;
            }

            .section-header__desc {
                text-align: left;
            }

            .projects-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .service-item {
                grid-template-columns: 1fr;
            }

            .service-item--reverse {
                direction: ltr;
            }

            .why-us-bento {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
            }

            .testimonial-card.active {
                grid-template-columns: 1fr;
            }

            .testimonial-card__photo {
                aspect-ratio: 16/9;
            }

            .faq-layout {
                grid-template-columns: 1fr;
            }

            .footer__top {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* ============================================================
           RESPONSIVE — MOBILE (max 640px)
        ============================================================ */
        @media (max-width: 640px) {
            #navbar {
                padding: 16px 20px;
            }

            #hero-section {
                padding: 80px 20px 32px;
            }

            .hero__thumbnail {
                display: none;
            }

            #intro-section,
            #featured-work-section,
            #agency-section,
            #services-section,
            #why-us-section,
            #testimonials-section,
            #faq-section,
            #cta-section,
            #footer-section {
                padding: 70px 20px;
            }

            .intro__logos-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .why-us-bento {
                grid-template-columns: 1fr;
            }

            .testimonial-card__body {
                padding: 32px 24px;
            }

            .footer__top {
                grid-template-columns: 1fr;
            }

            .footer__brand-name {
                font-size: 14vw;
            }
        }
    </style>
</head>
<body>

<!-- ================================================================
     NAV OVERLAY (full-screen menu)
================================================================ -->
<div id="nav-overlay">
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
     NAVBAR SECTION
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

    <button class="navbar__close-btn" id="menu-close-navbar-btn" aria-label="Close menu" style="display:none;">
        &times;
    </button>
</header>


<!-- ================================================================
     HERO SECTION
================================================================ -->
<section id="hero-section">
    {{-- Dynamic: hero background set via inline style from controller --}}
    {{-- Example: style="background-image: url('{{ $hero->image_url }}')" --}}

    <div class="hero__content">
        <h1 class="hero__heading">
            {{ $hero['heading'] ?? 'Create cinematic visuals that captivate every audience' }}
        </h1>
        <div class="hero__scroll-hint">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>
    </div>

    {{-- Floating thumbnail --}}
    <div class="hero__thumbnail">
        {{-- Dynamic: thumbnail image from controller --}}
        {{-- style="background-image: url('{{ $hero['thumbnail_url'] ?? '' }}')" --}}
        <div class="hero__thumbnail-play">
            <div class="hero__thumbnail-play-btn">
                <svg viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="3,1 11,6 3,11"/>
                </svg>
            </div>
        </div>
    </div>
</section>


<!-- ================================================================
     INTRO SECTION
================================================================ -->
<section id="intro-section">
    <div class="intro__top">
        <div class="section-label">Introduction</div>
        <div>
            <h2 class="intro__heading">
                {{ $intro['heading'] ?? 'We craft cinematic visuals that inspire audiences, elevate storytelling, and empower brands to create meaningful, lasting impressions through seamless video production experiences.' }}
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
    </div>

    {{-- Partner logos grid — dynamic from controller --}}
    <div class="intro__logos-grid">
        @php
            $logos = $logos ?? [
                ['name' => 'Logoipsum Foundation'],
                ['name' => 'Logoipsum'],
                ['name' => 'Logoipsum'],
                ['name' => 'Logoipsum'],
                ['name' => 'Logoipsum'],
                ['name' => 'LOGOIPSUM'],
                ['name' => 'Logoipsum'],
                ['name' => 'Logoipsum'],
            ];
        @endphp
        @foreach($logos as $logo)
            <div class="intro__logo-cell">
                {{-- Dynamic: replace with <img> tag when logo images are available --}}
                {{-- <img src="{{ $logo['image_url'] }}" alt="{{ $logo['name'] }}"> --}}
                <span class="intro__logo-cell-text">{{ $logo['name'] }}</span>
            </div>
        @endforeach
    </div>
</section>


<!-- ================================================================
     FEATURED WORK SECTION
================================================================ -->
<section id="featured-work-section">
    <div class="section-header">
        <div class="section-label section-header__label">Featured Work</div>
        <h2 class="section-header__title">Our Best Creations</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $featuredWork['description'] ?? 'Discover our finest projects showcasing creativity, storytelling, and cinematic excellence.' }}
            </p>
            <a href="/projects" class="btn-primary">
                All Projects
                <span class="btn-arrow">
                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <line x1="2" y1="12" x2="12" y2="2"/>
                        <polyline points="5,2 12,2 12,9"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>

    {{-- Projects grid — dynamic from controller --}}
    <div class="projects-grid">
        @php
            $projects = $projects ?? [
                ['title' => 'Lumen Brew',   'category' => 'Video Production', 'date' => 'Nov 4, 2025', 'slug' => 'lumen-brew'],
                ['title' => 'Pulse Drive',  'category' => 'Creative Direction','date' => 'Apr 10, 2025','slug' => 'pulse-drive'],
                ['title' => 'Echo Frames',  'category' => 'Video Production', 'date' => 'Aug 4, 2024',  'slug' => 'echo-frames'],
                ['title' => 'Neon Drift',   'category' => 'Post Production',  'date' => 'Jan 18, 2025', 'slug' => 'neon-drift'],
                ['title' => 'Arc Studio',   'category' => 'Brand Films',      'date' => 'Mar 2, 2025',  'slug' => 'arc-studio'],
                ['title' => 'Vega Motion',  'category' => 'Commercials',      'date' => 'Dec 10, 2024', 'slug' => 'vega-motion'],
            ];
        @endphp
        @foreach($projects as $index => $project)
            <a href="/projects/{{ $project['slug'] }}"
               class="project-card project-card--{{ $index + 1 }}"
               {{-- Dynamic: set bg image when available --}}
               {{-- style="background-image: url('{{ $project['image_url'] ?? '' }}')" --}}
            >
                <div class="project-card__image"
                    {{-- style="background-image: url('{{ $project['image_url'] ?? '' }}')" --}}
                ></div>
                <div class="project-card__overlay"></div>
                <div class="project-card__info">
                    <h3 class="project-card__title">{{ $project['title'] }}</h3>
                    <div class="project-card__meta">
                        <span class="project-card__tag">{{ $project['category'] }}</span>
                        <span class="project-card__date">{{ $project['date'] }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>


<!-- ================================================================
     AGENCY SECTION (full-screen)
================================================================ -->
<section id="agency-section"
    {{-- Dynamic bg image: style="background-image: url('{{ $agency['bg_image'] ?? '' }}')" --}}
>
    <div class="agency__content">
        <div class="agency__brand">
            <div class="agency__brand-icon">
                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="8" r="5"/>
                    <circle cx="8" cy="8" r="2"/>
                </svg>
            </div>
            <span class="agency__brand-name">{{ $agency['brand'] ?? 'Dream Capture' }}</span>
        </div>

        <h2 class="agency__heading">
            {{ $agency['heading'] ?? "We're a creative video agency turning ideas into cinematic stories that inspire, engage, & elevate brands." }}
        </h2>

        <a href="/about" class="btn-primary">
            About Us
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
     SERVICES SECTION
================================================================ -->
<section id="services-section">
    <div class="section-header">
        <div class="section-label section-header__label">Our Services</div>
        <h2 class="section-header__title">What We Offer</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $servicesIntro ?? 'We create impactful videos that inspire audiences, tell stories, and elevate your brand.' }}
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

    {{-- Services list — dynamic from controller --}}
    <div class="services-list">
        @php
            $services = $services ?? [
                [
                    'title'       => 'Video Production',
                    'description' => 'We handle every stage from concept to filming, creating visuals that capture emotion and inspire audiences.',
                    'tags'        => ['Commercials', 'Brand Films', 'Product Videos', 'Corporate Shoots', 'Event Coverage'],
                    'image_url'   => '',
                    'reverse'     => false,
                ],
                [
                    'title'       => 'Creative Direction',
                    'description' => 'Strategic creative vision that brings your brand story to life through compelling narrative and visual identity.',
                    'tags'        => ['Art Direction', 'Concept Development', 'Visual Strategy', 'Brand Identity'],
                    'image_url'   => '',
                    'reverse'     => true,
                ],
                [
                    'title'       => 'Post Production',
                    'description' => 'Expert editing, color grading, and motion graphics that transform raw footage into cinematic masterpieces.',
                    'tags'        => ['Editing', 'Color Grading', 'Motion Graphics', 'Sound Design', 'VFX'],
                    'image_url'   => '',
                    'reverse'     => false,
                ],
            ];
        @endphp
        @foreach($services as $index => $service)
            <div class="service-item service-item--{{ $index + 1 }} {{ $service['reverse'] ? 'service-item--reverse' : '' }}">
                <div class="service-item__image"
                    {{-- style="background-image: url('{{ $service['image_url'] }}')" --}}
                ></div>
                <div class="service-item__body">
                    <h3 class="service-item__title">{{ $service['title'] }}</h3>
                    <p class="service-item__desc">{{ $service['description'] }}</p>
                    <div class="service-item__tags">
                        @foreach($service['tags'] as $tag)
                            <span class="service-item__tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>


<!-- ================================================================
     WHY CHOOSE US SECTION
================================================================ -->
<section id="why-us-section">
    <div class="section-header">
        <div class="section-label section-header__label">Why Choose Us</div>
        <h2 class="section-header__title">Why work with us</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $whyUs['description'] ?? 'We combine creativity, strategy, and expertise to deliver videos that truly inspire audiences.' }}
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

    <!-- Bento grid -->
    <div class="why-us-bento">

        <!-- Cell 1: Large portrait / image -->
        <div class="bento-cell bento-cell--image bento-cell--1">
            {{-- Dynamic image: style="background-image: url('{{ $whyUs['image1'] ?? '' }}')" --}}
            <div class="bento-cell__brand-badge">
                <svg width="14" height="14" viewBox="0 0 16 16" stroke="currentColor" fill="none" stroke-width="2">
                    <circle cx="8" cy="8" r="5"/><circle cx="8" cy="8" r="2"/>
                </svg>
                {{ $whyUs['brand'] ?? 'Dream Capture' }}
            </div>
        </div>

        <!-- Cell 2: Text card — Fast Turnaround -->
        <div class="bento-cell bento-cell--dark bento-cell--2">
            <div class="bento-cell__clock"></div>
            <h3 class="bento-cell__heading">
                {{ $whyUs['feature1'] ?? 'Fast Turnaround & On-Time Delivery' }}
            </h3>
        </div>

        <!-- Cell 3: Portrait / image -->
        <div class="bento-cell bento-cell--image bento-cell--3">
            {{-- Dynamic image: style="background-image: url('{{ $whyUs['image2'] ?? '' }}')" --}}
        </div>

        <!-- Cell 4: Large bottom image (camera) -->
        <div class="bento-cell bento-cell--image bento-cell--4">
            {{-- Dynamic image: style="background-image: url('{{ $whyUs['image3'] ?? '' }}')" --}}
        </div>

        <!-- Cell 5: Online/availability card -->
        <div class="bento-cell bento-cell--5" style="display:flex;flex-direction:column;justify-content:flex-end;">
            <div class="online-badge">Online</div>
            <p style="font-size:13px;color:#555;line-height:1.5;">
                {{ $whyUs['online_text'] ?? 'Available for new projects and collaborations' }}
            </p>
        </div>

        <!-- Cell 6: Quote card -->
        <div class="bento-cell bento-cell--6" style="display:flex;flex-direction:column;justify-content:flex-end;">
            <p class="quote-text">
                "{{ $whyUs['quote'] ?? "At Dream Capture, our goal is simple — to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering." }}"
            </p>
            <div class="quote-author">{{ $whyUs['quote_author'] ?? 'Dylan Cross' }}</div>
            <div class="quote-title">{{ $whyUs['quote_title'] ?? 'CEO & Co-Founder' }}</div>
        </div>
    </div>
</section>


<!-- ================================================================
     TESTIMONIALS SECTION
================================================================ -->
<section id="testimonials-section">
    <div class="section-header">
        <div class="section-label section-header__label">Testimonials</div>
        <h2 class="section-header__title">Our Happy Clients</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $testimonialsIntro ?? 'Hear from our amazing clients who trusted us to bring their creative visions to life.' }}
            </p>
            <a href="/services" class="btn-primary">
                What We Do
                <span class="btn-arrow">
                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                        <line x1="2" y1="12" x2="12" y2="2"/>
                        <polyline points="5,2 12,2 12,9"/>
                    </svg>
                </span>
            </a>
        </div>
    </div>

    {{-- Testimonials slider — dynamic from controller --}}
    <div class="testimonials-slider">
        @php
            $testimonials = $testimonials ?? [
                [
                    'metric'      => '7x',
                    'metric_label'=> 'Faster Delivery',
                    'quote'       => '"Dream Capture turned our concept into a cinematic masterpiece. Their team\'s creativity, precision, and speed truly exceeded our expectations from start to finish."',
                    'name'        => 'Olivia Bennett',
                    'role'        => 'Marketing Director',
                    'photo_class' => 'testimonial-card__photo--1',
                ],
                [
                    'metric'      => '98%',
                    'metric_label'=> 'Client Satisfaction',
                    'quote'       => '"Working with Dream Capture was a game-changer. The quality of their work and their ability to understand our brand story made everything seamless and impactful."',
                    'name'        => 'James Thornton',
                    'role'        => 'Brand Strategist',
                    'photo_class' => 'testimonial-card__photo--2',
                ],
                [
                    'metric'      => '3x',
                    'metric_label'=> 'Audience Engagement',
                    'quote'       => '"The video they produced for us went viral. Dream Capture brought our vision to life in ways we never imagined possible. Absolute professionals."',
                    'name'        => 'Sara Kimura',
                    'role'        => 'Creative Director',
                    'photo_class' => 'testimonial-card__photo--3',
                ],
            ];
        @endphp

        @foreach($testimonials as $index => $testimonial)
            <div class="testimonial-card {{ $index === 0 ? 'active' : '' }}" data-testimonial-index="{{ $index }}">
                <div class="testimonial-card__photo {{ $testimonial['photo_class'] }}"
                    {{-- style="background-image: url('{{ $testimonial['photo_url'] ?? '' }}')" --}}
                ></div>
                <div class="testimonial-card__body">
                    <div>
                        <div class="testimonial-card__metric">{{ $testimonial['metric'] }}</div>
                        <div class="testimonial-card__metric-label">{{ $testimonial['metric_label'] }}</div>
                        <p class="testimonial-card__quote">{{ $testimonial['quote'] }}</p>
                    </div>
                    <div class="testimonial-card__footer">
                        <div>
                            <div class="testimonial-card__author-name">{{ $testimonial['name'] }}</div>
                            <div class="testimonial-card__author-role">{{ $testimonial['role'] }}</div>
                        </div>
                        {{-- Navigation arrows only on last card in loop but controlled by JS --}}
                        @if($index === 0)
                            <div class="testimonial-card__nav">
                                <button class="testimonial-card__nav-btn" id="testimonial-prev" aria-label="Previous">
                                    <svg viewBox="0 0 14 14"><polyline points="9,2 4,7 9,12"/></svg>
                                </button>
                                <button class="testimonial-card__nav-btn" id="testimonial-next" aria-label="Next">
                                    <svg viewBox="0 0 14 14"><polyline points="5,2 10,7 5,12"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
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
        <!-- Left side image -->
        <div class="faq-image"
            {{-- style="background-image: url('{{ $faqImage ?? '' }}')" --}}
        ></div>

        <!-- Right side accordion -->
        <div class="faq-list">
            @php
                $faqs = $faqs ?? [
                    [
                        'question' => 'How long does a typical video project take?',
                        'answer'   => 'Most projects are completed within two to three weeks, depending on complexity and client feedback timelines.',
                    ],
                    [
                        'question' => 'Do you handle both filming and editing?',
                        'answer'   => 'Yes, we offer end-to-end production services including pre-production planning, on-location filming, and full post-production editing.',
                    ],
                    [
                        'question' => 'Can I request revisions after delivery?',
                        'answer'   => 'Absolutely. We include revision rounds in all our packages. Additional rounds can be arranged at a standard rate.',
                    ],
                    [
                        'question' => 'What industries do you work with?',
                        'answer'   => 'We work across a wide range of industries including fashion, automotive, food & beverage, technology, real estate, and live events.',
                    ],
                    [
                        'question' => 'Do you provide custom pricing options?',
                        'answer'   => 'Yes, we tailor our pricing to the specific scope and needs of each project. Contact us for a custom quote.',
                    ],
                    [
                        'question' => 'How can I get started with Dream Capture?',
                        'answer'   => 'Simply reach out via our Contact page. We\'ll schedule a discovery call to discuss your project goals and timeline.',
                    ],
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
     CTA SECTION
================================================================ -->
<section id="cta-section"
    {{-- Dynamic bg image: style="background-image: url('{{ $cta['bg_image'] ?? '' }}')" --}}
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

        <!-- Brand image -->
        <div class="footer__brand-image"
            {{-- style="background-image: url('{{ $footer['image'] ?? '' }}')" --}}
        ></div>

        <!-- Main Pages nav -->
        <div class="footer__nav-group">
            <div class="footer__nav-title">Main Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/">Homepage</a></li>
                <li><a href="/about">About us</a></li>
                <li><a href="/contact">Contact us</a></li>
                <li><a href="/404">404</a></li>
            </ul>
        </div>

        <!-- CMS Pages nav -->
        <div class="footer__nav-group">
            <div class="footer__nav-title">CMS Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/services">Services</a></li>
                <li><a href="/projects">Projects</a></li>
                <li><a href="/blog">Blogs</a></li>
            </ul>
        </div>

        <!-- Social links -->
        <div class="footer__nav-group">
            <div class="footer__nav-title">Follow us on</div>
            <ul class="footer__social-list">
                @php
                    $socials = $socials ?? [
                        ['name' => 'Facebook',   'url' => '#'],
                        ['name' => 'Instagram',  'url' => '#'],
                        ['name' => 'X-Twitter',  'url' => '#'],
                        ['name' => 'Dribbble',   'url' => '#'],
                        ['name' => 'Youtube',    'url' => '#'],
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

    <!-- Big brand name at bottom -->
    <div class="footer__brand-name">Dream Capture</div>
</footer>


<!-- ================================================================
     JAVASCRIPT
================================================================ -->
<script>
    /* ------------------------------------------------
       Navbar — scroll effect
    ------------------------------------------------ */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    /* ------------------------------------------------
       Nav overlay — open / close
    ------------------------------------------------ */
    const navOverlay         = document.getElementById('nav-overlay');
    const menuOpenBtn        = document.getElementById('menu-open-btn');
    const menuCloseNavbarBtn = document.getElementById('menu-close-navbar-btn');

    function openMenu() {
        navOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        menuOpenBtn.style.display = 'none';
        menuCloseNavbarBtn.style.display = 'flex';
    }

    function closeMenu() {
        navOverlay.classList.remove('active');
        document.body.style.overflow = '';
        menuOpenBtn.style.display = 'flex';
        menuCloseNavbarBtn.style.display = 'none';
    }

    menuOpenBtn.addEventListener('click', openMenu);
    menuCloseNavbarBtn.addEventListener('click', closeMenu);

    /* ------------------------------------------------
       Testimonials slider
    ------------------------------------------------ */
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    let currentTestimonial = 0;

    function showTestimonial(index) {
        testimonialCards.forEach(card => card.classList.remove('active'));
        testimonialCards[index].classList.add('active');
        currentTestimonial = index;
    }

    document.getElementById('testimonial-prev')?.addEventListener('click', () => {
        const prev = (currentTestimonial - 1 + testimonialCards.length) % testimonialCards.length;
        showTestimonial(prev);
    });

    document.getElementById('testimonial-next')?.addEventListener('click', () => {
        const next = (currentTestimonial + 1) % testimonialCards.length;
        showTestimonial(next);
    });

    // Move nav buttons to active card footer on slide change
    const navButtons = document.querySelector('.testimonial-card__nav');

    function moveNavButtons() {
        const activeCard = document.querySelector('.testimonial-card.active');
        const footer     = activeCard?.querySelector('.testimonial-card__footer');
        if (footer && navButtons && !footer.contains(navButtons)) {
            footer.appendChild(navButtons);
        }
    }

    document.getElementById('testimonial-prev')?.addEventListener('click', moveNavButtons);
    document.getElementById('testimonial-next')?.addEventListener('click', moveNavButtons);

    /* ------------------------------------------------
       FAQ accordion
    ------------------------------------------------ */
    document.querySelectorAll('.faq-item__question').forEach(btn => {
        btn.addEventListener('click', () => {
            const item     = btn.closest('.faq-item');
            const isOpen   = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-item').forEach(i => {
                i.classList.remove('open');
                i.querySelector('.faq-item__question').setAttribute('aria-expanded', 'false');
            });

            // Open clicked (toggle)
            if (!isOpen) {
                item.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>

</body>
</html>
