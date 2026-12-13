/* ==========================================================================
   REM Real Estate Management — About Us Page Functionality
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remAboutMobileToggle');
    const navLinks = document.getElementById('remAboutNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remAboutLangBtn');
    const langMenu = document.getElementById('remAboutLangMenu');
    const currentLang = document.getElementById('remAboutCurrentLang');

    if (langBtn && langMenu) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = langMenu.classList.toggle('is-open');
            langBtn.setAttribute('aria-expanded', String(isOpen));
        });

        langMenu.querySelectorAll('button[data-lang]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const code = btn.getAttribute('data-lang');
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
    // 3. Consultation Inquiry Modal
    // ----------------------------------------------------------------------
    const modal = document.getElementById('remAboutModal');
    const topicInput = document.getElementById('remAboutTopicInput');

    function openConsultationModal(topic = 'Property Consultation') {
        if (!modal) return;
        if (topicInput) topicInput.value = topic;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeConsultationModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-open-consultation]').forEach((btn) => {
        btn.addEventListener('click', () => {
            openConsultationModal(btn.getAttribute('data-open-consultation') || 'Property Consultation');
        });
    });

    document.querySelectorAll('[data-close-about-modal]').forEach((el) => {
        el.addEventListener('click', closeConsultationModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeConsultationModal();
        }
    });

    // ----------------------------------------------------------------------
    // 4. Inquiry Form Submission
    // ----------------------------------------------------------------------
    const inquiryForm = document.getElementById('remAboutInquiryForm');
    const feedbackEl = document.getElementById('remAboutFormFeedback');

    if (inquiryForm && feedbackEl) {
        inquiryForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = inquiryForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            feedbackEl.textContent = 'Sending inquiry...';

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
                    feedbackEl.textContent = 'Thank you. Our team will get back to you shortly.';
                    inquiryForm.reset();
                    setTimeout(closeConsultationModal, 1500);
                } else {
                    feedbackEl.textContent = 'Could not submit right now. Please call +389 70 886 624 or email info@rem.mk.';
                }
            } catch (_) {
                feedbackEl.textContent = 'Network error. Please try again or reach us at info@rem.mk.';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // ----------------------------------------------------------------------
    // 5. Subtle Scroll Reveal for Values & Mission Sections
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