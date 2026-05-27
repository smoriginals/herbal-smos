// =============================================
// assets/js/main.js - Global JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ── Navbar scroll effect ──
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 60);
        });
    }

    // ── Mobile Nav Toggle ──
    const hamburger = document.querySelector('.hamburger');
    const mobileNav = document.querySelector('.mobile-nav');
    const overlay   = document.querySelector('.mobile-nav-overlay');

    function openMobileNav() {
        hamburger && hamburger.classList.add('open');
        mobileNav && mobileNav.classList.add('open');
        overlay   && overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeMobileNav() {
        hamburger && hamburger.classList.remove('open');
        mobileNav && mobileNav.classList.remove('open');
        overlay   && overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    hamburger && hamburger.addEventListener('click', function () {
        this.classList.contains('open') ? closeMobileNav() : openMobileNav();
    });
    overlay && overlay.addEventListener('click', closeMobileNav);

    // Close mobile nav on link click
    document.querySelectorAll('.mobile-nav a').forEach(function (link) {
        link.addEventListener('click', closeMobileNav);
    });

    // ── Admin/User Panel Sidebar Toggle ──
    const sidebarToggle  = document.querySelector('.sidebar-toggle');
    const panelSidebar   = document.querySelector('.panel-sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');

    function openSidebar() {
        panelSidebar   && panelSidebar.classList.add('open');
        sidebarOverlay && sidebarOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        panelSidebar   && panelSidebar.classList.remove('open');
        sidebarOverlay && sidebarOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    sidebarToggle  && sidebarToggle.addEventListener('click', openSidebar);
    sidebarOverlay && sidebarOverlay.addEventListener('click', closeSidebar);

    // ── Scroll Reveal ──
    const revealElements = document.querySelectorAll('[data-reveal]');
    if (revealElements.length && 'IntersectionObserver' in window) {
        const revealObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = entry.target.dataset.delay || '0s';
                    entry.target.classList.add('animate-fadeInUp');
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealElements.forEach(function (el) {
            el.style.opacity = '0';
            revealObs.observe(el);
        });
    }

    // ── Counter Animation ──
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        const countObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el     = entry.target;
                    const target = parseInt(el.dataset.count, 10);
                    const suffix = el.dataset.suffix || '';
                    let start    = 0;
                    const step   = Math.ceil(target / 60);
                    const timer  = setInterval(function () {
                        start += step;
                        if (start >= target) { start = target; clearInterval(timer); }
                        el.textContent = start.toLocaleString() + suffix;
                    }, 25);
                    countObs.unobserve(el);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(function (c) { countObs.observe(c); });
    }

    // ── Newsletter form ──
    const newsletterForms = document.querySelectorAll('.newsletter-form');
    newsletterForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const input = form.querySelector('input[type="email"]');
            if (input && input.value.trim()) {
                showToast('Thank you for subscribing! 🌿', 'success');
                input.value = '';
            }
        });
    });

    // ── Toast ──
    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.style.cssText = [
            'position:fixed', 'bottom:2rem', 'right:2rem',
            'background:' + (type === 'success' ? '#2d5a3d' : '#c0392b'),
            'color:#fff', 'padding:.9rem 1.5rem', 'border-radius:10px',
            'font-size:.88rem', 'font-weight:600', 'z-index:9999',
            'box-shadow:0 8px 30px rgba(0,0,0,.2)', 'transform:translateY(100px)',
            'transition:transform .4s cubic-bezier(.4,0,.2,1)', 'max-width:320px',
        ].join(';');
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(function () { toast.style.transform = 'translateY(0)'; }, 10);
        setTimeout(function () {
            toast.style.transform = 'translateY(100px)';
            setTimeout(function () { toast.remove(); }, 400);
        }, 3500);
    }

    // ── Active nav link highlight ──
    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-links a, .mobile-nav a').forEach(function (link) {
        const href = link.getAttribute('href') || '';
        if (href === currentPath || (currentPath === '' && href === 'index.php')) {
            link.classList.add('active');
        }
    });
});
