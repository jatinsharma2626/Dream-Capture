@extends('web.master')

@section('title', 'About Us | Dream Capture')
@section('description', 'About Dream Capture - A creative video agency crafting cinematic stories')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-about.css') }}">
@endsection

@section('content')
<section id="about-hero-section">

    <div class="about-hero__text-area">

        <div class="about-hero__trust">
            <div class="about-hero__avatars">
                <div class="about-hero__avatar about-hero__avatar--1"></div>
                <div class="about-hero__avatar about-hero__avatar--2"></div>
                <div class="about-hero__avatar about-hero__avatar--3"></div>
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

        <div class="about-hero__heading-area">
            <h1 class="about-hero__heading">
                {{ $aboutPage?->detail('introduction')?->heading }}
            </h1>
            <p class="about-hero__subtitle">
                {{ $aboutPage?->detail('introduction')?->description }}
            </p>
        </div>
    </div>

</section>

<div id="about-hero-image"></div>


<section id="story-section">

    <div class="story-list">

            <div class="story-item">
                <div class="story-item__number">1 .</div>
                <h2 class="story-item__title">{{ $aboutPage?->detail('our-story')?->heading }}</h2>
                <p class="story-item__text">{{ $aboutPage?->detail('our-story')?->description }}</p>
            </div>
            <div class="story-item">
                <div class="story-item__number">2 .</div>
                <h2 class="story-item__title">{{ $aboutPage?->detail('our-mission')?->heading }}</h2>
                <p class="story-item__text">{{ $aboutPage?->detail('our-mission')?->description }}</p>
            </div>

    </div>

    <div class="story-images">
        <div class="story-image story-image--1">{{ $aboutPage?->detail('our-story')?->image }}</div>
        <div class="story-image story-image--2">{{ $aboutPage?->detail('our-mission')?->image }}</div>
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

    <div class="team-grid">
        @foreach($team as $member)
            <div class="team-card">
                <div class="team-card__photo {{ $member['photo'] }}"></div>
                <div class="team-card__body">
                    <div>
                        <h3 class="team-card__name">{{ $member['name'] }}</h3>
                        <p class="team-card__role">{{ $member['role'] }}</p>
                    </div>
                    <div class="team-card__socials">
                        @foreach($member['socials'] as $social)
                            <a href="{{ $social['url'] }}" class="team-card__social-btn" target="_blank" rel="noopener"
                                aria-label="{{ ucfirst($social['name']) }}">
                                @if($social['name'] === 'x-twitter')
                                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 1l5 5.5L1 13h2l3.5-4 3.5 4H13L8 7l5-6h-2L8 5 4.5 1H1z"/>
                                    </svg>
                                @elseif($social['name'] === 'dribbble')
                                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="7" cy="7" r="6"/>
                                        <path d="M1.5 4.5c1.5 1 3.5 1.5 5.5 1.5s4-.5 5.5-1.5"/>
                                        <path d="M4 1.5c1 2 1.5 4.5 1.5 7"/>
                                        <path d="M10 1.5c-1 2-1.5 4.5-1.5 7"/>
                                    </svg>
                                @elseif($social['name'] === 'instagram')
                                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="1" y="1" width="12" height="12" rx="3"/>
                                        <circle cx="7" cy="7" r="3"/>
                                        <circle cx="10.5" cy="3.5" r="0.5" fill="currentColor" stroke="none"/>
                                    </svg>
                                @elseif($social['name'] === 'linkedin')
                                    <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="1" y="1" width="12" height="12" rx="2"/>
                                        <line x1="4" y1="5.5" x2="4" y2="10"/>
                                        <line x1="4" y1="3.5" x2="4" y2="4"/>
                                        <path d="M7 5.5v4.5M7 7.5c0-1 .8-2 2-2s2 1 2 2V10"/>
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</section>


<div id="showreel-section">
    <button class="showreel__play-btn" aria-label="Play showreel">
        <svg viewBox="0 0 22 22" xmlns="http://www.w3.org/2000/svg">
            <polygon points="5,2 20,11 5,20"/>
        </svg>
    </button>
</div>


<section id="awards-section">

    <div class="section-header">
        <div class="section-label section-header__label">Awards &amp; Recognitions</div>
        <h2 class="section-header__title">{{ $aboutPage?->detail('our-achievements')?->heading }}</h2>
        <div class="section-header__meta">
            <p class="section-header__desc">
                {{ $aboutPage?->detail('our-achievements')?->heading }}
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

    <div class="awards-table">
        <div class="awards-table__header">
            <div class="awards-table__header-cell">Awwwards:</div>
            <div class="awards-table__header-cell">Description:</div>
            <div class="awards-table__header-cell awards-table__header-cell--right">Year:</div>
        </div>

        @foreach($ourAchievements as $award)
            <div class="awards-table__row">
                <div class="awards-table__name">{{ $award['name'] }}</div>
                <div class="awards-table__desc">{{ $award['description'] }}</div>
                <div class="awards-table__year">{{ $award['year'] }}</div>
            </div>
        @endforeach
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
