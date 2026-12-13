/* ==========================================================================
   REM Real Estate Management — Pricing Page Functionality (pricing.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remPrcMobileToggle');
    const navLinks = document.getElementById('remPrcNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remPrcLangBtn');
    const langMenu = document.getElementById('remPrcLangMenu');
    const currentLang = document.getElementById('remPrcCurrentLang');

    if (langBtn && langMenu) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = langMenu.classList.toggle('is-open');
            langBtn.setAttribute('aria-expanded', String(isOpen));
        });

        langMenu.querySelectorAll('button[data-lang]').forEach((item) => {
            item.addEventListener('click', () => {
                const code = item.getAttribute('data-lang');
                if (currentLang && code) {
                    currentLang.textContent = code;
                }
                langMenu.classList.remove('is-open');
                langBtn.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', () => {
            langMenu.classList.remove('is-open');
            langBtn.setAttribute('aria-expanded', 'false');
        });
    }

    // ----------------------------------------------------------------------
    // 3. "CHOOSE PLAN" Selection -> Scroll & Attach Plan to Proposal CTA
    // ----------------------------------------------------------------------
    const chooseButtons = document.querySelectorAll('.rem-prc-btn-choose[data-plan]');
    const bespokeSection = document.getElementById('bespoke-pricing-section');
    const selectedBadge = document.getElementById('remPrcSelectedBadge');
    const inquireBtn = document.getElementById('remPrcInquireBtn');

    chooseButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const planLabel = btn.getAttribute('data-plan') || '';

            if (selectedBadge && planLabel) {
                selectedBadge.hidden = false;
                selectedBadge.textContent = `Selected: ${planLabel}`;
            }

            if (inquireBtn && planLabel) {
                const baseUrl = inquireBtn.getAttribute('href')?.split('?')[0] || '/contact';
                inquireBtn.setAttribute('href', `${baseUrl}?plan=${encodeURIComponent(planLabel)}`);
            }

            if (bespokeSection) {
                bespokeSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    // ----------------------------------------------------------------------
    // 4. Scroll Reveal for Pricing Cards
    // ----------------------------------------------------------------------
    const revealEls = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1 }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
});