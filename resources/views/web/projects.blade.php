@extends('web.master')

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
            <h1 class="projects-hero__heading">{{ $projectPage?->detail('our-projects')?->heading }}</h1>
            <p class="projects-hero__subtitle">
                {{ $projectPage?->detail('our-projects')?->description }}
            </p>
        </div>
    </div>
    <div class="projects-hero__metrics">
            <div class="projects-hero__metric">
                <div class="projects-hero__metric-value">
                    <span class="js-count-up" data-count-to="{{ (int) ($projectPage?->detail('projects-delivered')?->description ?? 0) }}">0</span><span>+</span>
                </div>
                <div class="projects-hero__metric-label">{{ $projectPage?->detail('projects-delivered')?->heading }}</div>
            </div>
            <div class="projects-hero__metric">
                <div class="projects-hero__metric-value">
                    <span class="js-count-up" data-count-to="{{ (int) ($projectPage?->detail('industries-served')?->description ?? 0) }}">0</span><span>+</span>
                </div>
                <div class="projects-hero__metric-label">{{ $projectPage?->detail('industries-served')?->heading }}</div>
            </div>
            <div class="projects-hero__metric">
                <div class="projects-hero__metric-value">
                    <span class="js-count-up" data-count-to="{{ (int) ($projectPage?->detail('client-satisfaction')?->description ?? 0) }}">0</span><span>%</span>
                </div>
                <div class="projects-hero__metric-label">{{ $projectPage?->detail('client-satisfaction')?->heading }}</div>
            </div>
    </div>
</section>

<section id="featured-project-section">
    @if($featuredProject)
        <a href="{{ route('project.show', $featuredProject['slug']) }}" class="featured-project">
            <div class="featured-project__image" style="{{ filled($featuredProject['image']) ? "background-image: url('{$featuredProject['image']}');" : '' }}" aria-label="{{ $featuredProject['image_alt'] ?? $featuredProject['title'] }}"></div>
            <div class="featured-project__content">
                <div>
                    <div class="featured-project__eyebrow">Featured Project</div>
                    <h2 class="featured-project__title">{{ $featuredProject['title'] }}</h2>
                    <p class="featured-project__desc">
                        {{ $featuredProject['description'] }}
                    </p>
                </div>
                <div class="featured-project__meta">
                    <span class="project-meta-tag">{{ $featuredProject['category'] }}</span>
                    <span class="project-meta-tag">{{ $featuredProject['year'] }}</span>
                </div>
            </div>
        </a>
    @endif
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
                href="{{ route('project.show', $project['slug']) }}"
                class="project-showcase-card project-showcase-card--{{ ($index % 8) + 1 }}"
                data-category="{{ \Illuminate\Support\Str::slug($project['category']) }}"
            >
                <div class="project-showcase-card__image" style="{{ filled($project['image']) ? "background-image: url('{$project['image']}');" : '' }}" aria-label="{{ $project['image_alt'] ?? $project['title'] }}"></div>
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
        <div class="section-label">{{ $projectPage?->detail('our-approach')?->heading }}</div>
        <h2 class="projects-process__title">{{ $projectPage?->detail('our-approach')?->description }}</h2>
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
            <div class="projects-process__card">
                <div class="projects-process__number">01</div>
                <h3 class="projects-process__card-title">{{ $projectPage?->detail('creative-discovery')?->heading }}</h3>
                <p class="projects-process__card-desc">{{ $projectPage?->detail('creative-discovery')?->description }}</p>
            </div>
             <div class="projects-process__card">
                <div class="projects-process__number">01</div>
                <h3 class="projects-process__card-title">{{ $projectPage?->detail('production-precision')?->heading }}</h3>
                <p class="projects-process__card-desc">{{ $projectPage?->detail('production-precision')?->description }}</p>
            </div>
             <div class="projects-process__card">
                <div class="projects-process__number">01</div>
                <h3 class="projects-process__card-title">{{ $projectPage?->detail('polished-delivery')?->heading }}</h3>
                <p class="projects-process__card-desc">{{ $projectPage?->detail('polished-delivery')?->description }}</p>
            </div>

    </div>
</section>

<section id="projects-cta-section">
    <div class="projects-cta__content">
        <span class="projects-cta__label">{{ $projectPage?->detail('start-a-project')?->heading }}</span>
        <h2 class="projects-cta__heading">
            {{ $projectPage?->detail('start-a-project')?->description }}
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
<script src="{{ asset('js/web/common.js') }}"></script>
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
