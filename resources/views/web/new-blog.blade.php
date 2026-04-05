@extends('web.layouts.app')

@section('title', 'Blog | Dream Capture')
@section('description', 'Blog - Dream Capture | Creative insights, production tips & behind-the-scenes stories')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-blog.css') }}">
@endsection

@section('content')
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


<div id="load-more-section">
    <button class="btn-load-more" id="load-more-btn">
        Load More Articles
    </button>
</div>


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

