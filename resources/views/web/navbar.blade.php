<div id="nav-overlay">
    <button class="nav-overlay__close" id="nav-close-btn" aria-label="Close menu">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/>
        </svg>
    </button>
    <nav class="nav-overlay__links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About Us</a>
        <a href="{{ route('services') }}">Services</a>
        <a href="{{ route('projects') }}">Projects</a>
        <a href="{{ route('blog') }}">Blog</a>
        <a href="{{ route('contact') }}">Contact Us</a>
    </nav>
</div>

<header id="navbar">
    <a href="{{ route('home') }}" class="navbar__logo">
        <span class="navbar__logo-frame">
            <svg class="navbar__logo-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 540 160" aria-label="Dream Capture logo" role="img">
                <defs>
                    <linearGradient id="circleGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#4ecfb3;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#3a9fd6;stop-opacity:1" />
                    </linearGradient>
                    <linearGradient id="textGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:#4ecfb3;stop-opacity:1" />
                        <stop offset="55%" style="stop-color:#4ab8d8;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#4a90d9;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <circle cx="76" cy="80" r="52" fill="url(#circleGrad)" />
                <text
                    x="76"
                    y="91"
                    font-family="'Arial Rounded MT Bold', 'Nunito', 'Helvetica Neue', Arial, sans-serif"
                    font-size="30"
                    font-weight="800"
                    fill="white"
                    text-anchor="middle"
                    letter-spacing="-1"
                >DC</text>
                <text
                    x="144"
                    y="96"
                    font-family="'Montserrat', 'Poppins', 'Helvetica Neue', Arial, sans-serif"
                    font-size="52"
                    font-weight="700"
                    fill="url(#textGrad)"
                    letter-spacing="-1"
                >DreamCapture</text>
                <text
                    x="146"
                    y="124"
                    font-family="'Montserrat', 'Helvetica Neue', Arial, sans-serif"
                    font-size="16"
                    font-weight="600"
                    fill="#f8feff"
                    fill-opacity="1"
                    letter-spacing="2.1"
                >STUDIO &amp; DIGITAL AGENCY</text>
            </svg>
        </span>
    </a>

    <button class="navbar__menu-btn" id="menu-open-btn" aria-label="Open menu">
        MENU
        <div class="navbar__menu-lines">
            <span></span>
            <span></span>
        </div>
    </button>

</header>
