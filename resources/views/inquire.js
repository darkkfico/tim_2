/* ==========================================================================
   REM Real Estate Management — Book a Meeting Page Functionality (calendar.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remCalMobileToggle');
    const navLinks = document.getElementById('remCalNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remCalLangBtn');
    const langMenu = document.getElementById('remCalLangMenu');
    const currentLang = document.getElementById('remCalCurrentLang');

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
    // 3. Select Styling State for Meeting Reason
    // ----------------------------------------------------------------------
    const reasonSelect = document.getElementById('cal_reason');
    if (reasonSelect) {
        const updateReasonColor = () => {
            reasonSelect.classList.toggle('has-value', Boolean(reasonSelect.value));
        };
        updateReasonColor();
        reasonSelect.addEventListener('change', updateReasonColor);
    }

    // ----------------------------------------------------------------------
    // 4. Meeting Format Toggle (ONLINE / IN PERSON)
    // ----------------------------------------------------------------------
    const formatButtons = document.querySelectorAll('.rem-cal-format-btn[data-format]');
    const formatInput = document.getElementById('cal_meeting_format');

    formatButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const fmt = btn.getAttribute('data-format') || 'online';
            formatButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-selected', active);
                b.setAttribute('aria-pressed', String(active));
            });
            if (formatInput) {
                formatInput.value = fmt;
            }
        });
    });

    // ----------------------------------------------------------------------
    // 5. December 2026 Calendar Grid & Date Selection
    // ----------------------------------------------------------------------
    const daysGrid = document.getElementById('remCalDaysGrid');
    const dateInput = document.getElementById('cal_meeting_date');

    if (daysGrid && dateInput) {
        // December 1, 2026 is a Tuesday -> Monday-first offset = 1 (MO empty, TU = 1)
        const leadingEmptyCells = 1;
        const daysInDecember = 31;
        let selectedDay = 17;

        const initialMatch = dateInput.value.match(/^2026-12-(\d{2})$/);
        if (initialMatch) {
            const parsed = parseInt(initialMatch[1], 10);
            if (parsed >= 1 && parsed <= 31) {
                selectedDay = parsed;
            }
        }

        const renderDecember2026 = () => {
            daysGrid.innerHTML = '';

            for (let i = 0; i < leadingEmptyCells; i++) {
                const spacer = document.createElement('span');
                spacer.className = 'rem-cal-day-empty';
                spacer.setAttribute('aria-hidden', 'true');
                daysGrid.appendChild(spacer);
            }

            for (let day = 1; day <= daysInDecember; day++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'rem-cal-day-btn';
                btn.textContent = String(day);

                const isPast = day < 14;
                if (isPast) {
                    btn.disabled = true;
                }

                if (day === selectedDay && !isPast) {
                    btn.classList.add('is-selected');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    btn.setAttribute('aria-pressed', 'false');
                }

                btn.addEventListener('click', () => {
                    if (isPast) return;
                    selectedDay = day;
                    const padded = String(day).padStart(2, '0');
                    dateInput.value = `2026-12-${padded}`;
                    renderDecember2026();
                });

                daysGrid.appendChild(btn);
            }
        };

        renderDecember2026();
    }

    // ----------------------------------------------------------------------
    // 6. Time Slot Selection
    // ----------------------------------------------------------------------
    const slotButtons = document.querySelectorAll('.rem-cal-slot-btn[data-time]');
    const timeInput = document.getElementById('cal_meeting_time');

    slotButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const slot = btn.getAttribute('data-time') || '11:00';
            slotButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-selected', active);
                b.setAttribute('aria-pressed', String(active));
            });
            if (timeInput) {
                timeInput.value = slot;
            }
        });
    });

    // ----------------------------------------------------------------------
    // 7. Booking Form Submission
    // ----------------------------------------------------------------------
    const bookingForm = document.getElementById('rem-booking-form');
    const feedbackEl = document.getElementById('remCalFeedback');

    if (bookingForm && feedbackEl) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            feedbackEl.textContent = 'Confirming your meeting request...';

            const chosenDate = dateInput ? dateInput.value : '2026-12-17';
            const chosenTime = timeInput ? timeInput.value : '11:00';
            const chosenFormat = formatInput && formatInput.value === 'in_person' ? 'In Person (Skopje)' : 'Online';

            try {
                const response = await fetch(bookingForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(bookingForm),
                });

                if (response.ok) {
                    feedbackEl.textContent = `Meeting requested for ${chosenDate} at ${chosenTime} (${chosenFormat}, Skopje time).`;
                    bookingForm.reset();
                } else {
                    feedbackEl.textContent = 'Could not submit right now. Please call +389 70 886 624 or email info@rem.mk.';
                }
            } catch (_) {
                feedbackEl.textContent = `Request noted for ${chosenDate} at ${chosenTime} (${chosenFormat}, Skopje time). For immediate assistance, call +389 70 886 624.`;
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // ----------------------------------------------------------------------
    // 8. Scroll Reveal for Media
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