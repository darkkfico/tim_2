/* ==========================================================================
   REM Real Estate Management — Services Page Functionality
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Menu Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remMobileToggle');
    const navLinks = document.getElementById('remNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remLangBtn');
    const langMenu = document.getElementById('remLangMenu');
    const currentLangEl = document.getElementById('remCurrentLang');

    if (langBtn && langMenu) {
        langBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = langMenu.classList.toggle('is-open');
            langBtn.setAttribute('aria-expanded', String(isOpen));
        });

        langMenu.querySelectorAll('button[data-lang]').forEach((item) => {
            item.addEventListener('click', () => {
                const selected = item.getAttribute('data-lang');
                if (currentLangEl && selected) {
                    currentLangEl.textContent = selected;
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
    // 3. Modals Helper (Service Details Modal & Inquiry Modal)
    // ----------------------------------------------------------------------
    const serviceModal = document.getElementById('remServiceModal');
    const inquiryModal = document.getElementById('remInquiryModal');
    const inquirySubjectInput = document.getElementById('inquiryServiceSubject');

    function openModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.add('is-open');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAllModals() {
        [serviceModal, inquiryModal].forEach((modalEl) => {
            if (modalEl) {
                modalEl.classList.remove('is-open');
                modalEl.setAttribute('aria-hidden', 'true');
            }
        });
        document.body.style.overflow = '';
    }

    // Close on backdrop or X button
    document.querySelectorAll('[data-close-modal]').forEach((el) => {
        el.addEventListener('click', closeAllModals);
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });

    // ----------------------------------------------------------------------
    // 4. "LEARN MORE ->" Service Details Modal
    // ----------------------------------------------------------------------
    const modalServiceImg = document.getElementById('modalServiceImg');
    const modalServiceTitle = document.getElementById('modalServiceTitle');
    const modalServiceDetails = document.getElementById('modalServiceDetails');
    const modalServiceDeliverables = document.getElementById('modalServiceDeliverables');
    const modalInquireServiceBtn = document.getElementById('modalInquireServiceBtn');

    let activeServiceTitle = '';

    document.querySelectorAll('[data-service-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-title') || '';
            const details = btn.getAttribute('data-details') || '';
            const image = btn.getAttribute('data-image') || '';
            let deliverables = [];

            try {
                deliverables = JSON.parse(btn.getAttribute('data-deliverables') || '[]');
            } catch (_) {
                deliverables = [];
            }

            activeServiceTitle = title;

            if (modalServiceImg) {
                modalServiceImg.src = image;
                modalServiceImg.alt = title;
            }
            if (modalServiceTitle) modalServiceTitle.textContent = title;
            if (modalServiceDetails) modalServiceDetails.textContent = details;

            if (modalServiceDeliverables) {
                modalServiceDeliverables.innerHTML = '';
                deliverables.forEach((item) => {
                    const li = document.createElement('li');
                    li.textContent = item;
                    modalServiceDeliverables.appendChild(li);
                });
            }

            openModal(serviceModal);
        });
    });

    // Switch from Service Details Modal -> Inquiry Modal with prefilled service
    if (modalInquireServiceBtn) {
        modalInquireServiceBtn.addEventListener('click', () => {
            closeAllModals();
            if (inquirySubjectInput) {
                inquirySubjectInput.value = activeServiceTitle;
            }
            openModal(inquiryModal);
        });
    }

    // ----------------------------------------------------------------------
    // 5. "INQUIRE NOW" Buttons -> Open Inquiry Modal
    // ----------------------------------------------------------------------
    document.querySelectorAll('[data-open-inquiry]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const topic = btn.getAttribute('data-open-inquiry') || 'General Service Inquiry';
            if (inquirySubjectInput) {
                inquirySubjectInput.value = topic;
            }
            openModal(inquiryModal);
        });
    });

    // ----------------------------------------------------------------------
    // 6. Optional AJAX Form Submission Feedback
    // ----------------------------------------------------------------------
    const inquiryForm = document.getElementById('remInquiryForm');
    const formFeedback = document.getElementById('remFormFeedback');

    if (inquiryForm && formFeedback) {
        inquiryForm.addEventListener('submit', async (e) => {
            // If you want standard Laravel form submission, remove e.preventDefault()
            e.preventDefault();

            const submitBtn = inquiryForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            formFeedback.textContent = 'Sending inquiry...';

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
                    formFeedback.textContent = 'Thank you. Our team in Skopje will contact you shortly.';
                    inquiryForm.reset();
                    setTimeout(closeAllModals, 1600);
                } else {
                    formFeedback.textContent = 'Unable to send right now. Please call +389 70 886 624 or email info@rem.mk.';
                }
            } catch (_) {
                formFeedback.textContent = 'Network error. Please try again or reach us at info@rem.mk.';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
});