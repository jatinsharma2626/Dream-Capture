<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Blog - Dream Capture | Creative insights, production tips & behind-the-scenes stories">
    <title>Blog | Dream Capture</title>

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

        /* Meta pill tag (category / date / read time) */
        .meta-tag {
            display: inline-flex;
            align-items: center;
            font-size: 11px;
            font-weight: 500;
            color: #fff;
            background-color: #2a2a2a;
            border: 1px solid #333;
            padding: 6px 14px;
            border-radius: 100px;
            white-space: nowrap;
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
           BLOG HERO SECTION
        ============================================================ */
        #blog-hero-section {
            background-color: var(--color-bg);
            padding: 140px 48px 64px;
        }

        .blog-hero__grid {
            display: grid;
            grid-template-columns: 260px 1fr auto;
            gap: 40px;
            align-items: end;
        }

        .blog-hero__heading {
            font-size: clamp(40px, 6vw, 80px);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.0;
            color: #fff;
            margin-bottom: 16px;
        }

        .blog-hero__subtitle {
            font-size: 15px;
            color: var(--color-text-muted);
            line-height: 1.65;
            max-width: 400px;
        }

        .blog-hero__scroll {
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
        .blog-hero__scroll svg {
            width: 14px; height: 14px;
            stroke: #fff; stroke-width: 2; fill: none;
        }

        /* ============================================================
           FEATURED POST SECTION
        ============================================================ */
        #featured-post-section {
            padding: 0 48px 16px;
        }

        .featured-post {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            overflow: hidden;
            min-height: 460px;
        }

        .featured-post__image {
            background-size: cover;
            background-position: center;
            transition: transform 0.6s ease;

            /* REPLACE with actual featured post image:
               background-image: url('/path/to/featured.jpg'); */
            background-image: linear-gradient(160deg, #0a0a1a, #1a1030, #2d1505, #0a0508);
        }
        .featured-post:hover .featured-post__image { transform: scale(1.03); }

        .featured-post__content {
            background-color: var(--color-bg-card);
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .featured-post__title {
            font-size: clamp(22px, 2.5vw, 34px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
            margin-bottom: 16px;
        }

        .featured-post__desc {
            font-size: 14px;
            color: var(--color-text-muted);
            line-height: 1.7;
        }

        .featured-post__meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        /* ============================================================
           CATEGORY FILTER SECTION
        ============================================================ */
        #filter-section {
            padding: 48px 48px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .filter__heading {
            font-size: clamp(20px, 2.5vw, 28px);
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #fff;
        }

        .filter__buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter__btn {
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            background-color: transparent;
            border: 1px solid #333;
            padding: 9px 18px;
            border-radius: 100px;
            cursor: pointer;
            font-family: var(--font-family);
            transition: background-color var(--transition), border-color var(--transition);
            white-space: nowrap;
        }
        .filter__btn:hover { border-color: #666; }
        .filter__btn.active {
            background-color: #fff;
            border-color: #fff;
            color: #000;
        }

        /* ============================================================
           BLOG GRID SECTION
        ============================================================ */
        #blog-grid-section {
            padding: 0 48px 100px;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Blog card — base */
        .blog-card {
            display: flex;
            flex-direction: column;
            background-color: var(--color-bg-card);
            border-radius: var(--radius-card);
            overflow: hidden;
            transition: background-color var(--transition);
            cursor: pointer;
        }
        .blog-card:hover { background-color: #242424; }

        /* Blog card image */
        .blog-card__image {
            width: 100%;
            aspect-ratio: 16/9;
            background-size: cover;
            background-position: center;
            transition: transform 0.5s ease;
            flex-shrink: 0;

            /* REPLACE with actual post image:
               background-image: url('/path/to/post.jpg'); */
        }
        .blog-card:hover .blog-card__image { transform: scale(1.03); }

        /* Cards without image — hide image block */
        .blog-card--no-image .blog-card__image { display: none; }

        /* Blog card body */
        .blog-card__body {
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex: 1;
        }

        /* Title — larger on text-only cards */
        .blog-card__title {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.01em;
            line-height: 1.3;
            color: #fff;
            margin-bottom: 24px;
        }
        .blog-card--no-image .blog-card__title {
            font-size: clamp(20px, 2vw, 26px);
            margin-bottom: 32px;
        }

        /* Meta row */
        .blog-card__meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Individual card image gradient placeholders */
        .blog-card--1 .blog-card__image { background-image: linear-gradient(160deg, #08101e, #102240, #040810); }
        .blog-card--2 .blog-card__image { background-image: linear-gradient(160deg, #180808, #3d1010, #0a0404); }
        .blog-card--3 .blog-card__image { background-image: linear-gradient(160deg, #040818, #0a1030, #020408); }
        .blog-card--4 .blog-card__image { background-image: linear-gradient(160deg, #0a0a14, #08081a, #050510); }
        .blog-card--5 .blog-card__image { background-image: linear-gradient(160deg, #141008, #2d2010, #0a0808); }
        .blog-card--6 .blog-card__image { background-image: linear-gradient(160deg, #100814, #200a20, #080408); }

        /* Hidden state for filter */
        .blog-card.hidden { display: none; }

        /* ============================================================
           LOAD MORE BUTTON
        ============================================================ */
        #load-more-section {
            display: flex;
            justify-content: center;
            padding: 0 48px 60px;
        }

        .btn-load-more {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: transparent;
            border: 1px solid #333;
            color: #fff;
            font-family: var(--font-family);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 14px 32px;
            border-radius: var(--radius-btn);
            cursor: pointer;
            transition: border-color var(--transition), background-color var(--transition);
        }
        .btn-load-more:hover { border-color: #666; background-color: rgba(255,255,255,0.05); }

        /* ============================================================
           NEWSLETTER SECTION
        ============================================================ */
        #newsletter-section {
            background-color: var(--color-bg-card);
            margin: 0 48px 80px;
            border-radius: var(--radius-card);
            padding: 64px 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .newsletter__text {}
        .newsletter__label {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-text-muted);
            margin-bottom: 12px;
        }
        .newsletter__heading {
            font-size: clamp(22px, 3vw, 36px);
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
        }

        .newsletter__form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .newsletter__input {
            background-color: #111;
            border: 1px solid #333;
            border-radius: var(--radius-btn);
            color: #fff;
            font-family: var(--font-family);
            font-size: 14px;
            padding: 14px 24px;
            outline: none;
            min-width: 260px;
            transition: border-color var(--transition);
        }
        .newsletter__input::placeholder { color: #555; }
        .newsletter__input:focus { border-color: #555; }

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
            width:100%; max-width:340px; aspect-ratio:4/3;
            border-radius:var(--radius-card); overflow:hidden;
            background-image:linear-gradient(160deg,#0a1520,#102030,#050a10);
            background-size:cover; background-position:center;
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
            #blog-hero-section,
            #featured-post-section,
            #filter-section,
            #blog-grid-section,
            #load-more-section,
            #footer-section { padding-left: 32px; padding-right: 32px; }

            #newsletter-section { margin-left: 32px; margin-right: 32px; }

            .blog-hero__grid { grid-template-columns: 1fr 1fr; }
            .blog-hero__label { display: none; }

            .featured-post { grid-template-columns: 1fr; min-height: auto; }
            .featured-post__image { aspect-ratio: 16/8; }

            .footer__top { grid-template-columns: 1fr 1fr; }
        }

        /* ============================================================
           RESPONSIVE — MOBILE
        ============================================================ */
        @media (max-width: 640px) {
            #navbar { padding: 16px 20px; }

            #blog-hero-section { padding: 120px 20px 48px; }
            #featured-post-section,
            #blog-grid-section,
            #load-more-section,
            #footer-section { padding-left: 20px; padding-right: 20px; }

            #filter-section { padding: 36px 20px 24px; flex-direction: column; align-items: flex-start; }

            #newsletter-section { margin-left: 20px; margin-right: 20px; padding: 40px 28px; }
            .newsletter__input { min-width: 100%; }

            .blog-hero__grid { grid-template-columns: 1fr; gap: 20px; }
            .blog-hero__scroll { display: none; }

            .featured-post { grid-template-columns: 1fr; }
            .featured-post__content { padding: 28px; }

            .blog-grid { grid-template-columns: 1fr; }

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
     BLOG HERO SECTION
================================================================ -->
<section id="blog-hero-section">
    <div class="blog-hero__grid">

        <!-- Left: section label -->
        <div class="blog-hero__label">
            <span class="section-label">News &amp; Articles</span>
        </div>

        <!-- Center: heading + subtitle -->
        <div>
            <h1 class="blog-hero__heading">
                {{ $hero['heading'] ?? 'Latest News' }}
            </h1>
            <p class="blog-hero__subtitle">
                {{ $hero['subtitle'] ?? 'Explore creative insights, production tips, and behind-the-scenes stories from Dream Capture.' }}
            </p>
        </div>

        <!-- Right: scroll down -->
        <div class="blog-hero__scroll">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>

    </div>
</section>


<!-- ================================================================
     FEATURED POST SECTION
================================================================ -->
@php
    $featuredPost = $featuredPost ?? [
        'title'    => 'How visual storytelling transforms brands through creative direction',
        'desc'     => 'Explore how visual storytelling and creative direction combine to create brand experiences that captivate audiences and inspire emotion.',
        'category' => 'Creative Direction',
        'date'     => 'Nov 4, 2025',
        'read_time'=> '6 min read',
        'slug'     => 'how-visual-storytelling-transforms-brands-through-creative-direction',
        'image_url'=> '',
    ];
@endphp

<section id="featured-post-section">
    <a href="/blogs/{{ $featuredPost['slug'] }}" class="featured-post">

        <!-- Left: image -->
        <div class="featured-post__image"
            {{-- style="background-image: url('{{ $featuredPost['image_url'] }}')" --}}
        ></div>

        <!-- Right: content -->
        <div class="featured-post__content">
            <div>
                <h2 class="featured-post__title">{{ $featuredPost['title'] }}</h2>
                <p class="featured-post__desc">{{ $featuredPost['desc'] }}</p>
            </div>
            <div class="featured-post__meta">
                <span class="meta-tag">{{ $featuredPost['category'] }}</span>
                <span class="meta-tag">{{ $featuredPost['date'] }}</span>
                <span class="meta-tag">{{ $featuredPost['read_time'] }}</span>
            </div>
        </div>

    </a>
</section>


<!-- ================================================================
     CATEGORY FILTER SECTION
================================================================ -->
@php
    $categories = $categories ?? [
        'All Articles',
        'Video Production',
        'Creative Direction',
        'Post-Production & Editing',
    ];
@endphp

<section id="filter-section">
    <h2 class="filter__heading">Explore by category</h2>
    <div class="filter__buttons">
        @foreach($categories as $index => $category)
            <button
                class="filter__btn {{ $index === 0 ? 'active' : '' }}"
                data-filter="{{ $index === 0 ? 'all' : \Str::slug($category) }}"
            >
                {{ $category }}
            </button>
        @endforeach
    </div>
</section>


<!-- ================================================================
     BLOG GRID SECTION
================================================================ -->
<section id="blog-grid-section">

    @php
        $posts = $posts ?? [
            [
                'title'      => 'Why cinematic storytelling matters in modern video production',
                'category'   => 'Video Production',
                'date'       => 'Nov 4, 2025',
                'read_time'  => '4 min read',
                'slug'       => 'why-cinematic-storytelling-matters-in-modern-video-production',
                'has_image'  => false,
                'image_url'  => '',
            ],
            [
                'title'      => 'How creative direction defines the success of visual campaigns',
                'category'   => 'Creative Direction',
                'date'       => 'Nov 4, 2025',
                'read_time'  => '5 min read',
                'slug'       => 'how-creative-direction-defines-the-success-of-visual-campaigns',
                'has_image'  => false,
                'image_url'  => '',
            ],
            [
                'title'      => 'Why post-production shapes the emotional impact of storytelling',
                'category'   => 'Post-Production & Editing',
                'date'       => 'Nov 4, 2025',
                'read_time'  => '7 min read',
                'slug'       => 'why-post-production-shapes-the-emotional-impact-of-storytelling',
                'has_image'  => true,
                'image_url'  => '',
            ],
            [
                'title'      => 'How visual storytelling transforms brands through creative direction',
                'category'   => 'Creative Direction',
                'date'       => 'Nov 4, 2025',
                'read_time'  => '6 min read',
                'slug'       => 'how-visual-storytelling-transforms-brands-through-creative-direction',
                'has_image'  => true,
                'image_url'  => '',
            ],
            [
                'title'      => 'How storytelling enhances emotional depth in brand videos',
                'category'   => 'Video Production',
                'date'       => 'Oct 20, 2025',
                'read_time'  => '5 min read',
                'slug'       => 'how-storytelling-enhances-emotional-depth-in-brand-videos',
                'has_image'  => true,
                'image_url'  => '',
            ],
            [
                'title'      => 'The role of color grading in cinematic video production',
                'category'   => 'Post-Production & Editing',
                'date'       => 'Oct 14, 2025',
                'read_time'  => '4 min read',
                'slug'       => 'the-role-of-color-grading-in-cinematic-video-production',
                'has_image'  => true,
                'image_url'  => '',
            ],
        ];
    @endphp

    <div class="blog-grid" id="blog-grid">
        @foreach($posts as $index => $post)
            <a
                href="/blogs/{{ $post['slug'] }}"
                class="blog-card blog-card--{{ $index + 1 }} {{ !$post['has_image'] ? 'blog-card--no-image' : '' }}"
                data-category="{{ \Str::slug($post['category']) }}"
            >
                {{-- Image (only if post has one) --}}
                @if($post['has_image'])
                    <div class="blog-card__image"
                        {{-- style="background-image: url('{{ $post['image_url'] }}')" --}}
                    ></div>
                @endif

                <div class="blog-card__body">
                    <h3 class="blog-card__title">{{ $post['title'] }}</h3>
                    <div class="blog-card__meta">
                        <span class="meta-tag">{{ $post['category'] }}</span>
                        <span class="meta-tag">{{ $post['date'] }}</span>
                        <span class="meta-tag">{{ $post['read_time'] }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

</section>


<!-- ================================================================
     LOAD MORE BUTTON
================================================================ -->
<div id="load-more-section">
    <button class="btn-load-more" id="load-more-btn">
        Load More Articles
    </button>
</div>


<!-- ================================================================
     NEWSLETTER SECTION
================================================================ -->
<section id="newsletter-section">
    <div class="newsletter__text">
        <div class="newsletter__label">Stay Updated</div>
        <h2 class="newsletter__heading">
            {{ $newsletter['heading'] ?? "Get creative insights delivered to your inbox" }}
        </h2>
    </div>
    <form class="newsletter__form" onsubmit="return false;">
        <input
            type="email"
            class="newsletter__input"
            placeholder="Enter your email address"
            aria-label="Email address"
        >
        <button type="submit" class="btn-primary">
            Subscribe
            <span class="btn-arrow">
                <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                    <line x1="2" y1="12" x2="12" y2="2"/>
                    <polyline points="5,2 12,2 12,9"/>
                </svg>
            </span>
        </button>
    </form>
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
    /* ------------------------------------------------
       Navbar scroll effect
    ------------------------------------------------ */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    /* ------------------------------------------------
       Nav overlay open / close
    ------------------------------------------------ */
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

    /* ------------------------------------------------
       Category filter
    ------------------------------------------------ */
    const filterBtns = document.querySelectorAll('.filter__btn');
    const blogCards  = document.querySelectorAll('.blog-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;

            /* Update active button */
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            /* Show / hide cards */
            blogCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });

    /* ------------------------------------------------
       Load more (placeholder — hook into real pagination)
    ------------------------------------------------ */
    document.getElementById('load-more-btn')?.addEventListener('click', function () {
        /* Replace this with an AJAX call or Laravel pagination */
        this.textContent = 'No more articles';
        this.disabled    = true;
        this.style.opacity = '0.4';
    });
</script>

</body>
</html>
