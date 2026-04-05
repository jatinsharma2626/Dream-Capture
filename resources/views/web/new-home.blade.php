@extends('web.layouts.app')

@section('title', 'Dream Capture | Cinematic Visuals')
@section('description', 'Dream Capture - Create cinematic visuals that captivate every audience')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-home.css') }}">
@endsection

@section('content')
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

    {{-- Partner logos grid â€” dynamic from controller --}}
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

    {{-- Projects grid â€” dynamic from controller --}}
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

    {{-- Services list â€” dynamic from controller --}}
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

        <!-- Cell 2: Text card â€” Fast Turnaround -->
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
                "{{ $whyUs['quote'] ?? "At Dream Capture, our goal is simple â€” to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering." }}"
            </p>
            <div class="quote-author">{{ $whyUs['quote_author'] ?? 'Dylan Cross' }}</div>
            <div class="quote-title">{{ $whyUs['quote_title'] ?? 'CEO & Co-Founder' }}</div>
        </div>
    </div>
</section>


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

    {{-- Testimonials slider â€” dynamic from controller --}}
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


@endsection

@section('scripts')
<script>
(() => {
/* ------------------------------------------------
       Navbar â€” scroll effect
    ------------------------------------------------ */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    /* ------------------------------------------------
       Nav overlay â€” open / close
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
})();
</script>
@endsection

