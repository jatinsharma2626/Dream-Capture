(() => {
    const animateCount = (element) => {
        const target = Number(element.dataset.countTo || 0);
        const duration = 1400;
        const startTime = performance.now();

        const step = (currentTime) => {
            const progress = Math.min((currentTime - startTime) / duration, 1);
            const easedProgress = 1 - Math.pow(1 - progress, 3);
            const currentValue = Math.round(target * easedProgress);

            element.textContent = currentValue.toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    };

    const initCounters = () => {
        const counters = document.querySelectorAll('.js-count-up');

        if (!counters.length) {
            return;
        }

        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                animateCount(entry.target);
                currentObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.35,
        });

        counters.forEach((counter) => {
            observer.observe(counter);
        });
    };

    const initNavbar = () => {
        const navbar = document.getElementById('navbar');

        if (!navbar) {
            return;
        }

        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });
    };

    const initOverlayMenu = () => {
        const navOverlay = document.getElementById('nav-overlay');
        const menuOpenBtn = document.getElementById('menu-open-btn');
        const navCloseBtn = document.getElementById('nav-close-btn');

        if (!navOverlay || !menuOpenBtn || !navCloseBtn) {
            return;
        }

        menuOpenBtn.addEventListener('click', () => {
            navOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        navCloseBtn.addEventListener('click', () => {
            navOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });
    };

    const initFaqAccordion = () => {
        const faqButtons = document.querySelectorAll('.faq-item__question');

        if (!faqButtons.length) {
            return;
        }

        faqButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const item = button.closest('.faq-item');

                if (!item) {
                    return;
                }

                const isOpen = item.classList.contains('open');

                document.querySelectorAll('.faq-item').forEach((faqItem) => {
                    faqItem.classList.remove('open');
                    faqItem.querySelector('.faq-item__question')?.setAttribute('aria-expanded', 'false');
                });

                if (!isOpen) {
                    item.classList.add('open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });
    };

    initCounters();
    initNavbar();
    initOverlayMenu();
    initFaqAccordion();
})();
