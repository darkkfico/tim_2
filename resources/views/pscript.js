document.addEventListener('DOMContentLoaded', () => {
    /* Header turns solid after the hero */
    const header = document.getElementById('header');
    const onScroll = () => header.classList.toggle('is-solid', window.scrollY > 60);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Mobile menu */
    const toggle = document.getElementById('navToggle');
    const nav = document.getElementById('nav');
    const setMenu = (open) => {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
    };
    toggle.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
    nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));

    /* Language dropdown */
    const lang = document.getElementById('lang');
    const langBtn = lang.querySelector('.lang__btn');
    langBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const open = lang.classList.toggle('is-open');
        langBtn.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', () => {
        lang.classList.remove('is-open');
        langBtn.setAttribute('aria-expanded', 'false');
    });

    /* Services slider (home page only) */
    const track = document.getElementById('track');
    const prev = document.getElementById('prev');
    const next = document.getElementById('next');
    if (track && prev && next) {

        const step = () => {
            const card = track.querySelector('.card');
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            return card.getBoundingClientRect().width + gap;
        };
        const updateArrows = () => {
            prev.disabled = track.scrollLeft <= 4;
            next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        };
        prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
        next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
        track.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);
        updateArrows();
    }

    /* Contact form: simple client-side check, server validates too */
    const form = document.getElementById('contactForm');
    if (form) form.addEventListener('submit', (e) => {
        const required = form.querySelectorAll('[required]');
        let valid = true;
        required.forEach((el) => {
            const empty = !el.value.trim();
            el.closest('.field').style.borderBottomColor = empty ? '#a33a2a' : '';
            if (empty) valid = false;
        });
        if (!valid) e.preventDefault();
    });
});