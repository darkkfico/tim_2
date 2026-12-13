/* ==========================================================================
   REM Real Estate Management — Service III Page Functionality (sv3.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remSv3MobileToggle');
    const navLinks = document.getElementById('remSv3NavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remSv3LangBtn');
    const langMenu = document.getElementById('remSv3LangMenu');
    const currentLang = document.getElementById('remSv3CurrentLang');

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
    // 3. "BOOK THIS SERVICE" Smooth Scroll & Focus Full Name
    // ----------------------------------------------------------------------
    const bookServiceBtn = document.getElementById('remSv3BookBtn');
    const requestSection = document.getElementById('request-service-section');
    const fullNameInput = document.getElementById('sv3_full_name');

    if (bookServiceBtn && requestSection) {
        bookServiceBtn.addEventListener('click', () => {
            requestSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => {
                if (fullNameInput) {
                    fullNameInput.focus({ preventScroll: true });
                }
            }, 550);
        });
    }

    // ----------------------------------------------------------------------
    // 4. Service Request Form Submission
    // ----------------------------------------------------------------------
    const requestForm = document.getElementById('remSv3RequestForm');
    const feedbackEl = document.getElementById('remSv3FormFeedback');

    if (requestForm && feedbackEl) {
        requestForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = requestForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            feedbackEl.textContent = 'Submitting your request...';

            try {
                const response = await fetch(requestForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(requestForm),
                });

                if (response.ok) {
                    feedbackEl.textContent = 'Thank you. Your Unoccupied Property Management request has been received.';
                    requestForm.reset();

                    const selectedServiceEl = document.getElementById('sv3_selected_service');
                    if (selectedServiceEl) {
                        selectedServiceEl.value = 'Selected Service: Unoccupied Property Management  (preselected)';
                    }
                } else {
                    feedbackEl.textContent = 'Could not submit right now. Please call +389 70 886 624 or email info@rem.mk.';
                }
            } catch (_) {
                feedbackEl.textContent = 'Network error. Please try again or contact info@rem.mk.';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // ----------------------------------------------------------------------
    // 5. Scroll Reveal for Cards & Media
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
            { threshold: 0.12 }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
});