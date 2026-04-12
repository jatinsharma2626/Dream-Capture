@extends('web.master')

@section('title', 'Contact Us | Dream Capture')
@section('description', "Contact Dream Capture - Let's Connect for collaborations, inquiries & creative opportunities")

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/new-contact.css') }}">
@endsection

@section('content')
<section id="contact-hero-section">
    <div class="contact-hero__grid">

        <div>
            <span class="section-label">Contact Us</span>
        </div>

        <div>
            <h1 class="contact-hero__heading">
                 {{ $contactPage?->detail('lets-connect')?->heading }}
            </h1>
            <p class="contact-hero__subtitle">
                 {{ $contactPage?->detail('lets-connect')?->description }}
            </p>
        </div>

    </div>
</section>


<section id="contact-form-section">
    <div class="contact-layout">

        <div class="contact-layout__image"></div>
        <div class="contact-layout__form">
            <form method="POST" action="{{ route('contact.submit') }}" class="form-fields">
                @csrf

                <div class="form-field">
                    <label class="form-field__label" for="contact-name">Your name:</label>
                    <input
                        type="text"
                        id="contact-name"
                        name="name"
                        class="form-field__input"
                        placeholder="Jane Smith"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label class="form-field__label" for="contact-email">Email Address</label>
                    <input
                        type="email"
                        id="contact-email"
                        name="email"
                        class="form-field__input"
                        placeholder="name@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-field">
                    <label class="form-field__label" for="contact-service">Select Services</label>
                    <div class="form-field__select-wrap">
                        <select
                            id="contact-service"
                            name="service"
                            class="form-field__select"
                        >
                            <option value="" disabled selected>Select...</option>
                            @php
                                $serviceOptions = $serviceOptions ?? [
                                    'Video Production',
                                    'Creative Direction',
                                    'Post-Production & Editing',
                                    'Brand Identity & Strategy',
                                    'Other',
                                ];
                            @endphp
                            @foreach($serviceOptions as $option)
                                <option value="{{ $option }}" {{ old('service') === $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-field__select-arrow">
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polyline points="4,6 8,10 12,6"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="form-field" style="border-bottom: none;">
                    <label class="form-field__label" for="contact-message">Message</label>
                    <textarea
                        id="contact-message"
                        name="message"
                        class="form-field__textarea"
                        placeholder="Write your message here..."
                        required
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="form-submit-btn">Submit</button>

            </form>
        </div>

    </div>
</section>


<div id="contact-map-section">
    <iframe
        src="{{ $contactPage?->detail('map')?->description }}"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Dream Capture Office Location"
    ></iframe>
</div>


{{-- <section id="contact-info-section">
    <div class="contact-info-grid">

        <div class="info-card">
            <div class="info-card__title">Contact us</div>
            <ul class="contact-details-list">
                @php
                    $contactDetails = $contactDetails ?? [
                        ['icon' => 'phone',    'value' => '+1 (310) 458-9274'],
                        ['icon' => 'email',    'value' => 'name@email.com'],
                        ['icon' => 'location', 'value' => 'Los Angeles, CA'],
                    ];
                @endphp
                @foreach($contactDetails as $detail)
                    <li class="contact-detail-item">
                        @if($detail['icon'] === 'phone')
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2C3 2 2 2 2 3c0 1 0 4 3 7s6 3 7 3c1 0 1-1 1-1l1-3-3-1-1 1c-1 0-3-1-4-2s-2-3-2-4l1-1L4 2H3z"/>
                            </svg>
                        @elseif($detail['icon'] === 'email')
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="8" cy="8" r="6"/>
                                <path d="M5 6c0 0 1.5 2 3 2s3-2 3-2"/>
                                <line x1="8" y1="8" x2="8" y2="12"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 1C5.8 1 4 2.8 4 5c0 3 4 9 4 9s4-6 4-9c0-2.2-1.8-4-4-4z"/>
                                <circle cx="8" cy="5" r="1.5"/>
                            </svg>
                        @endif
                        {{ $detail['value'] }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="info-card">
            <div class="info-card__title">Follow us on</div>
            <ul class="social-links-list">
                @php
                    $infoSocials = $infoSocials ?? [
                        ['name' => 'Dribbble',  'url' => '#'],
                        ['name' => 'Twitter-X', 'url' => '#'],
                        ['name' => 'LinkedIn',  'url' => '#'],
                    ];
                @endphp
                @foreach($infoSocials as $social)
                    <li>
                        <a href="{{ $social['url'] }}" class="social-link-item" target="_blank" rel="noopener noreferrer">
                            {{ $social['name'] }}
                            <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                                <line x1="2" y1="12" x2="12" y2="2"/>
                                <polyline points="5,2 12,2 12,9"/>
                            </svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="info-card office-card">
            <div class="office-card__header">
                <div class="info-card__title">Visit our Office</div>
            </div>
            <div class="office-card__image">
                <div class="office-card__globe"></div>
            </div>
        </div>

    </div>
</section> --}}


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


@endsection
