@extends('web.master')

@section('title', 'Dream Capture | Cinematic Visuals')
@section('description', 'Dream Capture - Create cinematic visuals that captivate every audience')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-home.css') }}">
@endsection

@section('content')
<section id="hero-section">
    <div class="hero__content">
        <h1 class="hero__heading">
        {{ $homePage?->detail('top-section')?->description }}
        </h1>
    </div>

    <div class="hero__thumbnail">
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
        <div class="section-label">{{ $homePage?->detail('introduction')?->heading }}</div>
        <div>
            <h2 class="intro__heading">
                {{ $homePage?->detail('introduction')?->description }}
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

    <div class="intro__logos-grid" data-partner-wall>
        @foreach($logos as $logo)
            <div class="intro__logo-cell" data-partner-cell>
                @if(!empty($logo['image']))
                    <img
                        src="{{ $logo['image'] }}"
                        alt="{{ $logo['name'] }}"
                        class="intro__logo-image"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                @endif
                <span class="intro__logo-cell-text" @if(!empty($logo['image'])) style="display: none;" @endif>{{ $logo['name'] }}</span>
            </div>
        @endforeach
    </div>
</section>


<section id="featured-work-section">
    <div class="section-header">
        <div class="section-label section-header__label">Featured Work</div>
        <h2 class="section-header__title">{{ $homePage?->detail('best-creation')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $homePage?->detail('best-creation')?->description }}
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

    <div class="projects-grid">
        @foreach($projects as $index => $project)
            <a href="{{ route('project.show', $project['url']) }}" class="project-card project-card--{{ $index + 1 }}">
                <div
                    class="project-card__image"
                    @if(!empty($project['image']))
                        style="background-image: url('{{ $project['image'] }}');"
                        aria-label="{{ $project['image_alt'] ?? $project['title'] }}"
                    @endif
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


<section id="agency-section">
    <div class="agency__content">
        <div class="agency__brand">
            <div class="agency__brand-icon">
                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="8" r="5"/>
                    <circle cx="8" cy="8" r="2"/>
                </svg>
            </div>
            <span class="agency__brand-name">{{ $homePage?->detail('about-us')?->heading }}</span>
        </div>

        <h2 class="agency__heading">
            {{ $homePage?->detail('about-us')?->description }}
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
        <h2 class="section-header__title">{{ $homePage?->detail('what-we-offer')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
               {{ $homePage?->detail('what-we-offer')?->heading }}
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

    <div class="services-list">
        @foreach($services as $index => $service)
            <div class="service-item service-item--{{ $index + 1 }} {{ $service['reverse'] ? 'service-item--reverse' : '' }}">
                <div
                    class="service-item__image"
                    @if(!empty($service['image_url']))
                        style="background-image: url('{{ $service['image_url'] }}');"
                        aria-label="{{ $service['image_alt'] ?? $service['title'] }}"
                    @endif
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


{{-- <section id="why-us-section">
    <div class="section-header">
        <div class="section-label section-header__label">Why Choose Us</div>
        <h2 class="section-header__title">{{ $homePage?->detail('why-choose-us')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $homePage?->detail('why-choose-us')?->heading }}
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

    <div class="why-us-bento">
        <div class="bento-cell bento-cell--image bento-cell--1">
            <div class="bento-cell__brand-badge">
                <svg width="14" height="14" viewBox="0 0 16 16" stroke="currentColor" fill="none" stroke-width="2">
                    <circle cx="8" cy="8" r="5"/><circle cx="8" cy="8" r="2"/>
                </svg>
                {{ $whyUs['brand'] ?? 'Dream Capture' }}
            </div>
        </div>

        <div class="bento-cell bento-cell--dark bento-cell--2">
            <div class="bento-cell__clock"></div>
            <h3 class="bento-cell__heading">
                {{ $whyUs['feature1'] ?? 'Fast Turnaround & On-Time Delivery' }}
            </h3>
        </div>

        <div class="bento-cell bento-cell--image bento-cell--3"></div>
        <div class="bento-cell bento-cell--image bento-cell--4"></div>
        <div class="bento-cell bento-cell--5" style="display:flex;flex-direction:column;justify-content:flex-end;">
            <div class="online-badge">Online</div>
            <p style="font-size:13px;color:#555;line-height:1.5;">
                {{ $whyUs['online_text'] ?? 'Available for new projects and collaborations' }}
            </p>
        </div>

        <div class="bento-cell bento-cell--6" style="display:flex;flex-direction:column;justify-content:flex-end;">
            <p class="quote-text">
                "{{ $whyUs['quote'] ?? "At Dream Capture, our goal is simple â€” to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering." }}"
            </p>
            <div class="quote-author">{{ $whyUs['quote_author'] ?? 'Dylan Cross' }}</div>
            <div class="quote-title">{{ $whyUs['quote_title'] ?? 'CEO & Co-Founder' }}</div>
        </div>
    </div>
</section> --}}


<section id="testimonials-section">
    <div class="section-header">
        <div class="section-label section-header__label">Testimonials</div>
        <h2 class="section-header__title">{{ $homePage?->detail('testimonials')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $homePage?->detail('testimonials')?->description }}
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

    <div class="testimonials-slider">
        @foreach($testimonials as $index => $testimonial)
            <div class="testimonial-card {{ $index === 0 ? 'active' : '' }}" data-testimonial-index="{{ $index }}">
                <div
                    class="testimonial-card__photo {{ empty($testimonial['image_url']) ? $testimonial['photo_class'] : '' }}"
                    @if(!empty($testimonial['image_url']))
                        style="background-image: url('{{ $testimonial['image_url'] }}');"
                        aria-label="{{ $testimonial['image_alt'] ?? $testimonial['name'] }}"
                    @endif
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
        <h2 class="section-header__title">{{ $homePage?->detail('faq')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
            {{ $homePage?->detail('faq')?->heading }}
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
        <div class="faq-image"></div>
        <div class="faq-list">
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


<section id="cta-section">
    <div class="cta__content">
        <span class="cta__label">{{ $homePage?->detail('lets-work-together')?->heading }}</span>
        <h2 class="cta__heading">
            {{ $homePage?->detail('lets-work-together')?->description }}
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
       Customer wall highlight
    ------------------------------------------------ */
    const partnerCells = document.querySelectorAll('[data-partner-cell]');
    let currentPartner = partnerCells.length ? partnerCells.length - 1 : 0;
    let partnerTimer = null;

    function setActivePartner(index) {
        partnerCells.forEach((cell, cellIndex) => {
            cell.classList.toggle('is-active', cellIndex === index);
        });
    }

    if (partnerCells.length) {
        setActivePartner(currentPartner);

        partnerTimer = window.setInterval(() => {
            currentPartner = (currentPartner - 1 + partnerCells.length) % partnerCells.length;
            setActivePartner(currentPartner);
        }, 1200);

        partnerCells.forEach((cell, index) => {
            cell.addEventListener('mouseenter', () => {
                currentPartner = index;
                setActivePartner(index);
            });
        });
    }

})();
</script>
@endsection
