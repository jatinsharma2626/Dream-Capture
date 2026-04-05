@extends('web.layouts.app')

@section('title', 'About Us | Dream Capture')
@section('description', 'About Dream Capture - A creative video agency crafting cinematic stories')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-about.css') }}">
@endsection

@section('content')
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
                    <span class="about-hero__star">â˜…</span>
                    <span class="about-hero__star">â˜…</span>
                    <span class="about-hero__star">â˜…</span>
                    <span class="about-hero__star">â˜…</span>
                    <span class="about-hero__star about-hero__star--empty">â˜…</span>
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

    {{-- Story items â€” dynamic from controller --}}
    @php
        $storyItems = $storyItems ?? [
            [
                'number'      => '001.',
                'title'       => 'Our Story',
                'description' => 'Dream Capture began with a simple yet powerful vision â€” to transform creative ideas into cinematic stories that inspire and connect people everywhere. From our humble beginnings as a small, passionate production team, we\'ve grown into a full-scale creative agency trusted by global brands. Today, we continue crafting visuals that spark emotion, build connection, and elevate every story we tell.',
            ],
            [
                'number'      => '002.',
                'title'       => 'Our Mission',
                'description' => 'Our mission is to deliver powerful, emotion-driven videos that deeply engage audiences, strengthen brands, and create lasting impressions. We believe every story deserves to be told with passion, precision, and creativity â€” transforming ideas into visuals that inspire, connect, and endure. At Dream Capture, we turn every client\'s vision into an unforgettable cinematic experience that truly stands out.',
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

    {{-- 2-column image grid â€” dynamic from controller --}}
    <div class="story-images">
        <div class="story-image story-image--1"
            {{-- style="background-image: url('{{ $storyImages[0] ?? '' }}')" --}}
        ></div>
        <div class="story-image story-image--2"
            {{-- style="background-image: url('{{ $storyImages[1] ?? '' }}')" --}}
        ></div>
    </div>

</section>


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

    {{-- Team grid â€” dynamic from controller --}}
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

    {{-- Awards table â€” dynamic from controller --}}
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

