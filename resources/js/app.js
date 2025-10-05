import './bootstrap';

window.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const nav = document.getElementById('sidebar-nav');
    if (!toggle || !nav) {
        return;
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const openNav = () => {
        nav.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
        if (!prefersReducedMotion) {
            nav.classList.add('animate-fade-in');
        }
    };

    const closeNav = () => {
        if (!prefersReducedMotion) {
            nav.classList.remove('animate-fade-in');
        }
        nav.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
    };

    if (window.innerWidth >= 1024) {
        nav.classList.remove('hidden');
        toggle.setAttribute('aria-expanded', 'true');
    }

    toggle.addEventListener('click', () => {
        const expanded = toggle.getAttribute('aria-expanded') === 'true';
        if (expanded) {
            closeNav();
        } else {
            openNav();
        }
    });

    toggle.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNav();
            toggle.focus();
        }
    });

    nav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) {
                closeNav();
            }
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            nav.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
        } else if (toggle.getAttribute('aria-expanded') === 'false') {
            nav.classList.add('hidden');
        }
    });
});