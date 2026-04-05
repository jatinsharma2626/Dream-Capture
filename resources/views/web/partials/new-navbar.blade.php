<div id="nav-overlay">
    <button class="nav-overlay__close" id="nav-close-btn" aria-label="Close menu">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/>
        </svg>
    </button>
    <nav class="nav-overlay__links">
        <a href="/">Home</a>
        <a href="/about">About Us</a>
        <a href="/services">Services</a>
        {{-- <a href="/projects">Projects</a> --}}
        <a href="/blog">Blog</a>
        <a href="/contact">Contact Us</a>
    </nav>
</div>

<header id="navbar">
    <a href="/" class="navbar__logo">
        <span class="navbar__logo-frame">
            <img src="{{ asset('web/dc-logo.jpeg') }}" alt="Dream Capture" class="navbar__logo-image">
        </span>
    </a>

    <button class="navbar__menu-btn" id="menu-open-btn" aria-label="Open menu">
        MENU
        <div class="navbar__menu-lines">
            <span></span>
            <span></span>
        </div>
    </button>

    <button class="navbar__close-btn" id="menu-close-navbar-btn" aria-label="Close menu" style="display:none;">
        &times;
    </button>
</header>
