@extends('web.master')

@section('title', 'Blog | Dream Capture')
@section('description', 'Blog - Dream Capture | Creative insights, production tips & behind-the-scenes stories')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-blog.css') }}">
@endsection

@section('content')
<section id="blog-hero-section">
    <div class="blog-hero__grid">

        <div class="blog-hero__label">
            <span class="section-label">News &amp; Articles</span>
        </div>

        <div>
            <h1 class="blog-hero__heading">
               {{ $blogPage?->detail('latest-news')?->heading }}
            </h1>
            <p class="blog-hero__subtitle">
               {{ $blogPage?->detail('latest-news')?->description }}
            </p>
        </div>

    </div>
</section>

<section id="featured-post-section">
    @if($featuredPost)
        <a href="{{ route('blog.show', $featuredPost['slug']) }}" class="featured-post">
            <div class="featured-post__image" style="{{ filled($featuredPost['image']) ? "background-image: url('{$featuredPost['image']}');" : '' }}"></div>
            <div class="featured-post__content">
                <div>
                    <h2 class="featured-post__title">{{ $featuredPost['title'] }}</h2>
                    <p class="featured-post__desc">{{ $featuredPost['desc'] }}</p>
                </div>
                <div class="featured-post__meta">
                    <span class="meta-tag">{{ $featuredPost['category'] }}</span>
                    <span class="meta-tag">{{ $featuredPost['date'] }}</span>
                </div>
            </div>
        </a>
    @endif
</section>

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


<section id="blog-grid-section">
    <div class="blog-grid" id="blog-grid">
        @foreach($posts as $index => $post)
            <a
                href="{{ route('blog.show', $post['slug']) }}"
                class="blog-card blog-card--{{ $index + 1 }} {{ !$post['has_image'] ? 'blog-card--no-image' : '' }}"
                data-category="{{ \Str::slug($post['category']) }}"
            >
                @if($post['has_image'])
                    <div class="blog-card__image" style="{{ filled($post['image']) ? "background-image: url('{$post['image']}');" : '' }}"></div>
                @endif

                <div class="blog-card__body">
                    <h3 class="blog-card__title">{{ $post['title'] }}</h3>
                    <div class="blog-card__meta">
                        <span class="meta-tag">{{ $post['category'] }}</span>
                        <span class="meta-tag">{{ $post['date'] }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

</section>


<div id="load-more-section">
    <button class="btn-load-more" id="load-more-btn">
        Load More Articles
    </button>
</div>


<section id="newsletter-section">
    <div class="newsletter__text">
        <div class="newsletter__label">{{ $blogPage?->detail('stay-updated')?->heading }}
        </div>
        <h2 class="newsletter__heading">
            {{ $blogPage?->detail('stay-updated')?->description }}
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


@endsection

@section('scripts')
<script>
(() => {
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
       Load more (placeholder â€” hook into real pagination)
    ------------------------------------------------ */
    document.getElementById('load-more-btn')?.addEventListener('click', function () {
        /* Replace this with an AJAX call or Laravel pagination */
        this.textContent = 'No more articles';
        this.disabled    = true;
        this.style.opacity = '0.4';
    });
})();
</script>
@endsection
