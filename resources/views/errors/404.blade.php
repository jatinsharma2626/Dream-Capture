@extends('web.layouts.app')

@section('title', '404 | Dream Capture')
@section('description', 'Dream Capture 404 page')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/error-404.css') }}">
@endsection

@section('content')
<main id="error-404">
    <div class="error-404__glow error-404__glow--left"></div>
    <div class="error-404__glow error-404__glow--right"></div>

    <div class="error-404__frame">
        <div class="error-404__code">404</div>
        <div class="error-404__label">Page Not Found</div>
        <h1 class="error-404__title">Lost in the Frame</h1>
        <p class="error-404__text">
            The page you're looking for doesn't exist.
            Let's guide you back home safely.
        </p>
        <a href="/" class="btn-primary error-404__button">
            Back To Home
            <span class="btn-arrow">
                <svg viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
                    <line x1="2" y1="12" x2="12" y2="2"/>
                    <polyline points="5,2 12,2 12,9"/>
                </svg>
            </span>
        </a>
    </div>
</main>
@endsection
