@extends('web.layouts.app')

@section('title', 'Services | Dream Capture')
@section('description', 'Services - Dream Capture | Expert video production, creative direction & post-production')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-services.css') }}">
@endsection

@section('content')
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

    {{-- Process steps â€” dynamic from controller --}}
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


@endsection

@section('scripts')
<script>
(() => {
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
})();
</script>
@endsection

