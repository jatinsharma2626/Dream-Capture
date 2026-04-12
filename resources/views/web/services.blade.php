@extends('web.master')

@section('title', 'Services | Dream Capture')
@section('description', 'Services - Dream Capture | Expert video production, creative direction & post-production')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-services.css') }}">
@endsection

@section('content')
<section id="services-hero-section">
    <div class="services-hero__grid">

        <div class="services-hero__label">
            <span class="section-label">Our Services</span>
        </div>

        <div class="services-hero__center">
            <h1 class="services-hero__heading">
                {{ $servicePage?->detail('our-services')?->heading }}
            </h1>
            <p class="services-hero__subtitle">
                {{ $servicePage?->detail('our-services')?->description }}
            </p>
        </div>

    </div>
</section>


<section id="services-list-section">
    @forelse($services as $index => $service)
        @php
            $styleVariant = ($index % 4) + 1;
            $imageStyle = filled($service['image_url']) ? "background-image: url('{$service['image_url']}');" : '';
        @endphp

        <div class="service-row service-row--{{ $styleVariant }} {{ $service['reverse'] ? 'service-row--reverse' : '' }}">
            <div class="service-row__image-wrap">
                <div class="service-row__image" style="{{ $imageStyle }}" aria-label="{{ $service['image_alt'] ?: $service['title'] }}"></div>
            </div>
            <div class="service-row__content">
                <div>
                    <div class="service-row__number">{{ $service['number'] }}</div>
                    <h2 class="service-row__title">{{ $service['title'] }}</h2>
                    <p class="service-row__desc">{{ $service['description'] }}</p>
                </div>

                @if (!empty($service['tags']))
                    <div class="service-row__tags">
                        @foreach($service['tags'] as $tag)
                            <span class="service-row__tag">{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="service-row service-row--1">
            <div class="service-row__content">
                <div>
                    <h2 class="service-row__title">Services coming soon</h2>
                    <p class="service-row__desc">Add services in the CMS and they will appear here automatically.</p>
                </div>
            </div>
        </div>
    @endforelse

</section>


<section id="process-section">

    <div class="process-header">
        <div class="section-label process-header__label">How We Work</div>
        <h2 class="process-header__title">{{ $servicePage?->detail('how-we-work')?->descritpion }}</h2>
        <div class="process-header__meta">
            <p class="process-header__desc">
                {{ $servicePage?->detail('how-we-work')?->descritpion }}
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

    <div class="process-steps">
            <div class="process-step">
                <div class="process-step__number">Step 01</div>
                <h3 class="process-step__title"> {{ $servicePage?->detail('discovery')?->heading }}</h3>
                <p class="process-step__desc"> {{ $servicePage?->detail('discovery')?->description }}</p>
            </div>
            <div class="process-step">
                <div class="process-step__number">Step 02</div>
                <h3 class="process-step__title"> {{ $servicePage?->detail('pre-production')?->heading }}</h3>
                <p class="process-step__desc"> {{ $servicePage?->detail('pre-production')?->description }}</p>
            </div>
            <div class="process-step">
                <div class="process-step__number">Step 03</div>
                <h3 class="process-step__title"> {{ $servicePage?->detail('pre-production')?->heading }}</h3>
                <p class="process-step__desc"> {{ $servicePage?->detail('pre-production')?->description }}</p>
            </div>
            <div class="process-step">
                <div class="process-step__number">Step 04</div>
                <h3 class="process-step__title">{{ $servicePage?->detail('post-delivery')?->heading }}</h3>
                <p class="process-step__desc"> {{ $servicePage?->detail('post-delivery')?->description }}</p>
            </div>
    </div>

</section>


<section id="stats-section">
    <div class="stats-grid">
            <div class="stat-cell">
                <div class="stat-cell__value">
                    <span class="js-count-up" data-count-to="{{ (int) ($servicePage?->detail('projects-completed')?->description ?? 0) }}">0</span><span>+</span>
                </div>
                <div class="stat-cell__label">{{ $servicePage?->detail('projects-completed')?->heading }}</div>
            </div>
            <div class="stat-cell">
                <div class="stat-cell__value">
                    <span class="js-count-up" data-count-to="{{ (int) ($servicePage?->detail('client-satisfaction-rate')?->description ?? 0) }}">0</span><span>%</span>
                </div>
                <div class="stat-cell__label">{{ $servicePage?->detail('client-satisfaction-rate')?->heading }}</div>
            </div>
            <div class="stat-cell">
                <div class="stat-cell__value">
                    <span class="js-count-up" data-count-to="{{ (int) ($servicePage?->detail('years-of-experience')?->description ?? 0) }}">0</span><span>+</span>
                </div>
                <div class="stat-cell__label">{{ $servicePage?->detail('years-of-experience')?->heading }}</div>
            </div>
            <div class="stat-cell">
                <div class="stat-cell__value">
                    <span class="js-count-up" data-count-to="{{ (int) ($servicePage?->detail('industry-awards')?->description ?? 0) }}">0</span><span>+</span>
                </div>
                <div class="stat-cell__label">{{ $servicePage?->detail('industry-awards')?->heading }}</div>
            </div>
    </div>
</section>


<section id="cta-section">
    <div class="cta__content">
        <span class="cta__label">{{ $servicePage?->detail('lets-work-together')?->heading }}</span>
        <h2 class="cta__heading">
            {{ $servicePage?->detail('lets-work-together')?->description }}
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
@endsection
