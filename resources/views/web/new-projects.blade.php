@extends('web.layouts.app')

@section('title', 'Projects | Dream Capture')
@section('description', 'Projects - Dream Capture | A curated portfolio of cinematic campaigns, brand films, and commercial visuals')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-projects.css') }}">
@endsection

@section('content')
<section id="projects-hero-section">
    <div class="projects-hero__grid">
        <div class="projects-hero__label">
            <span class="section-label">Our Projects</span>
        </div>
        <div>
            <h1 class="projects-hero__heading">{{ $hero['heading'] ?? 'Selected Work' }}</h1>
            <p class="projects-hero__subtitle">
                {{ $hero['subtitle'] ?? 'A curated showcase of brand films, commercial campaigns, and visual stories shaped with Dream Capture craft.' }}
            </p>
        </div>
        <div class="projects-hero__scroll">
            Scroll Down
            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                <line x1="7" y1="1" x2="7" y2="13"/>
                <polyline points="3,9 7,13 11,9"/>
            </svg>
        </div>
    </div>
    <div class="projects-hero__metrics">
        @foreach(($metrics ?? []) as $metric)
            <div class="projects-hero__metric">
                <div class="projects-hero__metric-value">{{ $metric['value'] }}<span>{{ $metric['suffix'] }}</span></div>
                <div class="projects-hero__metric-label">{{ $metric['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>

<section id="featured-project-section">
    <a href="/projects/{{ $featuredProject['slug'] ?? 'lumen-brew' }}" class="featured-project">
        <div class="featured-project__image"></div>
        <div class="featured-project__content">
            <div>
                <div class="featured-project__eyebrow">Featured Project</div>
                <h2 class="featured-project__title">{{ $featuredProject['title'] ?? 'Lumen Brew Launch Film' }}</h2>
                <p class="featured-project__desc">
                    {{ $featuredProject['description'] ?? 'A cinematic launch campaign blending product storytelling, tactile visuals, and atmospheric motion to position Lumen Brew as a premium lifestyle brand.' }}
                </p>
            </div>
            <div class="featured-project__meta">
                <span class="project-meta-tag">{{ $featuredProject['category'] ?? 'Brand Film' }}</span>
                <span class="project-meta-tag">{{ $featuredProject['year'] ?? '2025' }}</span>
                <span class="project-meta-tag">{{ $featuredProject['duration'] ?? '02:40' }}</span>
            </div>
        </div>
    </a>
</section>

<section id="projects-filter-section">
    <h2 class="projects-filter__heading">Browse the portfolio</h2>
    <div class="projects-filter__buttons">
        @foreach(($categories ?? ['All Projects']) as $index => $category)
            <button
                class="projects-filter__btn {{ $index === 0 ? 'active' : '' }}"
                data-filter="{{ $index === 0 ? 'all' : \Illuminate\Support\Str::slug($category) }}"
            >
                {{ $category }}
            </button>
        @endforeach
    </div>
</section>

<section id="projects-grid-section">
    <div class="projects-grid" id="projects-grid">
        @foreach(($projects ?? []) as $index => $project)
            <a
                href="/projects/{{ $project['slug'] }}"
                class="project-showcase-card project-showcase-card--{{ ($index % 8) + 1 }}"
                data-category="{{ \Illuminate\Support\Str::slug($project['category']) }}"
            >
                <div class="project-showcase-card__image"></div>
                <div class="project-showcase-card__overlay"></div>
                <div class="project-showcase-card__body">
                    <div class="project-showcase-card__top">
                        <span class="project-meta-tag">{{ $project['category'] }}</span>
                        <span class="project-meta-tag">{{ $project['year'] }}</span>
                    </div>
                    <div>
                        <h3 class="project-showcase-card__title">{{ $project['title'] }}</h3>
                        <p class="project-showcase-card__desc">{{ $project['description'] }}</p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section id="projects-process-section">
    <div class="projects-process__header">
        <div class="section-label">Our Approach</div>
        <h2 class="projects-process__title">From concept to final frame, every project is built to feel intentional.</h2>
        <a href="/contact" class="btn-primary">
            Start Your Project
            <span class="btn-arrow">
                <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                    <line x1="2" y1="12" x2="12" y2="2"/>
                    <polyline points="5,2 12,2 12,9"/>
                </svg>
            </span>
        </a>
    </div>
    <div class="projects-process__grid">
        @foreach(($process ?? []) as $step)
            <div class="projects-process__card">
                <div class="projects-process__number">{{ $step['number'] }}</div>
                <h3 class="projects-process__card-title">{{ $step['title'] }}</h3>
                <p class="projects-process__card-desc">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="projects-cta-section">
    <div class="projects-cta__content">
        <span class="projects-cta__label">{{ $cta['label'] ?? 'Start A Project' }}</span>
        <h2 class="projects-cta__heading">
            {{ $cta['heading'] ?? 'Have a campaign, product, or story in mind? Let Dream Capture turn it into a standout visual experience.' }}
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
    const filterBtns = document.querySelectorAll('.projects-filter__btn');
    const projectCards = document.querySelectorAll('.project-showcase-card');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;

            filterBtns.forEach((item) => item.classList.remove('active'));
            btn.classList.add('active');

            projectCards.forEach((card) => {
                const matches = filter === 'all' || card.dataset.category === filter;
                card.style.display = matches ? '' : 'none';
            });
        });
    });
})();
</script>
@endsection
