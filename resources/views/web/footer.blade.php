<footer id="footer-section">
    <div class="footer__top">
        <div class="footer__brand-image"></div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">Main Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/">Home</a></li>
                <li><a href="/about">About us</a></li>
                <li><a href="/contact">Contact us</a></li>
                <li><a href="/404">404</a></li>
            </ul>
        </div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">CMS Pages</div>
            <ul class="footer__nav-list">
                <li><a href="/services">Services</a></li>
                <li><a href="/projects">Projects</a></li>
                <li><a href="/blog">Blogs</a></li>
            </ul>
        </div>

        <div class="footer__nav-group">
            <div class="footer__nav-title">Follow us on</div>
            <ul class="footer__social-list">
                @php
                    $socials = $socials ?? [
                        ['name' => 'Facebook', 'url' => '#'],
                        ['name' => 'Instagram', 'url' => '#'],
                        ['name' => 'X-Twitter', 'url' => '#'],
                        ['name' => 'Dribbble', 'url' => '#'],
                        ['name' => 'Youtube', 'url' => '#'],
                    ];
                @endphp
                @foreach ($socials as $social)
                    <li>
                        <a href="{{ $social['url'] }}" class="footer__social-item" target="_blank" rel="noopener noreferrer">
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
    </div>

    <div class="footer__brand-name">
        <span class="footer__brand-text">Dream Capture</span>
    </div>
</footer>

<script>
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'auto';
    }

    const navbar = document.getElementById('navbar');
    const navOverlay = document.getElementById('nav-overlay');
    const menuOpenBtn = document.getElementById('menu-open-btn');
    const navCloseBtn = document.getElementById('nav-close-btn');

    window.addEventListener('scroll', () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        }
    });

    function openMenu() {
        if (navOverlay) {
            navOverlay.classList.add('active');
        }

        document.body.style.overflow = 'hidden';

        if (menuOpenBtn) {
            menuOpenBtn.style.display = 'none';
        }
    }

    function closeMenu() {
        if (navOverlay) {
            navOverlay.classList.remove('active');
        }

        document.body.style.overflow = '';

        if (menuOpenBtn) {
            menuOpenBtn.style.display = 'flex';
        }
    }

    menuOpenBtn?.addEventListener('click', openMenu);
    navCloseBtn?.addEventListener('click', closeMenu);

    document.querySelectorAll('#nav-overlay a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    const footerBrand = document.querySelector('.footer__brand-name');

    if (footerBrand && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                footerBrand.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.3,
        });

        observer.observe(footerBrand);
    } else if (footerBrand) {
        footerBrand.classList.add('is-visible');
    }

    const revealTargets = [
        ...document.querySelectorAll('section'),
        ...document.querySelectorAll('#contact-map-section'),
        ...document.querySelectorAll('.contact-layout'),
        ...document.querySelectorAll('.featured-post'),
        ...document.querySelectorAll('.featured-project'),
        ...document.querySelectorAll('.projects-hero__metrics'),
        ...document.querySelectorAll('#footer-section .footer__top'),
    ];

    const uniqueRevealTargets = [...new Set(revealTargets)].filter((element) => {
        if (!element) {
            return false;
        }

        if (element.id === 'hero-section') {
            return false;
        }

        return !element.classList.contains('scroll-3d-reveal');
    });

    uniqueRevealTargets.forEach((element, index) => {
        element.classList.add('scroll-3d-reveal');
        element.style.setProperty('--reveal-delay', `${Math.min(index * 35, 220)}ms`);
    });

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.16,
            rootMargin: '0px 0px -8% 0px',
        });

        uniqueRevealTargets.forEach((element) => {
            revealObserver.observe(element);
        });
    } else {
        uniqueRevealTargets.forEach((element) => {
            element.classList.add('is-visible');
        });
    }
</script>
