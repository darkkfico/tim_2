/* ==========================================================================
   REM Real Estate Management — Contact Page Functionality (contact.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remCntMobileToggle');
    const navLinks = document.getElementById('remCntNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remCntLangBtn');
    const langMenu = document.getElementById('remCntLangMenu');
    const currentLang = document.getElementById('remCntCurrentLang');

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
    // 3. Select Styling State for Inquiry Category
    // ----------------------------------------------------------------------
    const categorySelect = document.getElementById('cnt_category');
    if (categorySelect) {
        const updateSelectColor = () => {
            categorySelect.classList.toggle('has-value', Boolean(categorySelect.value));
        };
        updateSelectColor();
        categorySelect.addEventListener('change', updateSelectColor);
    }

    // ----------------------------------------------------------------------
    // 4. Inquiry Form Submission
    // ----------------------------------------------------------------------
    const inquiryForm = document.getElementById('remCntInquiryForm');
    const feedbackEl = document.getElementById('remCntFormFeedback');

    if (inquiryForm && feedbackEl) {
        inquiryForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = inquiryForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            feedbackEl.textContent = 'Sending your inquiry...';

            try {
                const response = await fetch(inquiryForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(inquiryForm),
                });

                if (response.ok) {
                    feedbackEl.textContent = 'Thank you. We have received your inquiry and will follow up shortly.';
                    inquiryForm.reset();
                    if (categorySelect) {
                        categorySelect.classList.remove('has-value');
                    }
                } else {
                    feedbackEl.textContent = 'Could not send right now. Please call +389 70 886 624 or email info@rem.mk.';
                }
            } catch (_) {
                feedbackEl.textContent = 'Network error. Please try again or contact info@rem.mk.';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // ----------------------------------------------------------------------
    // 5. Scroll Reveal for Media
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