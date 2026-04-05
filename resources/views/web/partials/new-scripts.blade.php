<script>
    const navbar = document.getElementById('navbar');
    const navOverlay = document.getElementById('nav-overlay');
    const menuOpenBtn = document.getElementById('menu-open-btn');
    const menuCloseNavbarBtn = document.getElementById('menu-close-navbar-btn');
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

        if (menuCloseNavbarBtn) {
            menuCloseNavbarBtn.style.display = 'flex';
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

        if (menuCloseNavbarBtn) {
            menuCloseNavbarBtn.style.display = 'none';
        }
    }

    menuOpenBtn?.addEventListener('click', openMenu);
    menuCloseNavbarBtn?.addEventListener('click', closeMenu);
    navCloseBtn?.addEventListener('click', closeMenu);

    document.querySelectorAll('#nav-overlay a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });
</script>
