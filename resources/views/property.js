/* ==========================================================================
   REM Real Estate Management — Properties Page Functionality (properties.js)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------------------------
    const mobileToggle = document.getElementById('remPrpMobileToggle');
    const navLinks = document.getElementById('remPrpNavLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('is-open');
        });
    }

    // ----------------------------------------------------------------------
    // 2. Language Selector Dropdown (EN / MK / SQ)
    // ----------------------------------------------------------------------
    const langBtn = document.getElementById('remPrpLangBtn');
    const langMenu = document.getElementById('remPrpLangMenu');
    const currentLang = document.getElementById('remPrpCurrentLang');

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
    // 3. Audience Mode Switcher (Property Owners vs Buyers & Investors)
    // ----------------------------------------------------------------------
    const modeOwnersBtn = document.getElementById('remPrpModeOwners');
    const modeBuyersBtn = document.getElementById('remPrpModeBuyers');
    const ownerGrid = document.getElementById('remPrpOwnerGrid');
    const listingsGrid = document.getElementById('remPrpListingsGrid');
    const intentSelect = document.getElementById('prp_intent');
    const statusEl = document.getElementById('remPrpFilterStatus');

    const setMode = (mode) => {
        const isOwners = mode === 'owners';

        if (modeOwnersBtn) {
            modeOwnersBtn.classList.toggle('is-active', isOwners);
            modeOwnersBtn.setAttribute('aria-pressed', String(isOwners));
        }

        if (modeBuyersBtn) {
            modeBuyersBtn.classList.toggle('is-active', !isOwners);
            modeBuyersBtn.setAttribute('aria-pressed', String(!isOwners));
        }

        if (ownerGrid) {
            ownerGrid.classList.toggle('is-hidden', !isOwners);
        }

        if (listingsGrid) {
            listingsGrid.classList.toggle('is-hidden', isOwners);
        }

        if (statusEl) {
            statusEl.textContent = isOwners
                ? ''
                : 'Showing curated opportunities for buyers & investors.';
        }
    };

    if (modeOwnersBtn) {
        modeOwnersBtn.addEventListener('click', () => setMode('owners'));
    }

    if (modeBuyersBtn) {
        modeBuyersBtn.addEventListener('click', () => {
            setMode('buyers');
            if (intentSelect && !intentSelect.value) {
                intentSelect.value = 'Buy';
            }
            applyFilters();
        });
    }

    // ----------------------------------------------------------------------
    // 4. Filter Bar Search & Clear
    // ----------------------------------------------------------------------
    const filterForm = document.getElementById('remPrpFilterForm');
    const clearBtn = document.getElementById('remPrpClearBtn');
    const locationSelect = document.getElementById('prp_location');
    const typeSelect = document.getElementById('prp_type');
    const bedroomsSelect = document.getElementById('prp_bedrooms');
    const sizeSelect = document.getElementById('prp_size');

    const applyFilters = () => {
        const intentVal = intentSelect ? intentSelect.value : '';
        const locationVal = locationSelect ? locationSelect.value : '';
        const typeVal = typeSelect ? typeSelect.value : '';
        const bedroomsVal = bedroomsSelect ? bedroomsSelect.value : '';
        const sizeVal = sizeSelect ? sizeSelect.value : '';

        const hasActiveFilter = Boolean(intentVal || locationVal || typeVal || bedroomsVal || sizeVal);

        if (hasActiveFilter && (intentVal === 'Buy' || intentVal === 'Invest' || !intentVal)) {
            setMode('buyers');
        }

        const listingCards = listingsGrid ? listingsGrid.querySelectorAll('.rem-prp-listing-card') : [];
        let visibleCount = 0;

        listingCards.forEach((card) => {
            const cIntent = card.getAttribute('data-intent') || '';
            const cLoc = card.getAttribute('data-location') || '';
            const cType = card.getAttribute('data-type') || '';
            const cBed = card.getAttribute('data-bedrooms') || '';

            const matchIntent = !intentVal || cIntent === intentVal;
            const matchLoc = !locationVal || cLoc === locationVal;
            const matchType = !typeVal || cType === typeVal;
            const matchBed = !bedroomsVal || cBed === bedroomsVal;

            const show = matchIntent && matchLoc && matchType && matchBed;
            card.classList.toggle('is-hidden', !show);
            if (show) visibleCount++;
        });

        if (statusEl && listingsGrid && !listingsGrid.classList.contains('is-hidden')) {
            const extras = sizeVal ? ` (size filter: ${sizeVal})` : '';
            statusEl.textContent = `Showing ${visibleCount} matching ${visibleCount === 1 ? 'property' : 'properties'}${extras}.`;
        }
    };

    if (filterForm) {
        filterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            applyFilters();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            if (filterForm) filterForm.reset();
            const listingCards = listingsGrid ? listingsGrid.querySelectorAll('.rem-prp-listing-card') : [];
            listingCards.forEach((card) => card.classList.remove('is-hidden'));
            setMode('owners');
        });
    }

    // ----------------------------------------------------------------------
    // 5. Scroll Reveal for Cards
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