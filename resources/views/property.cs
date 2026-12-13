/* ==========================================================================
   REM Real Estate Management — Properties Page (properties.blade.php)
   ========================================================================== */

:root {
    --rem-cream: #FAF6EE;
    --rem-dark-bg: #0D0F13;
    --rem-filter-bg: #12151A;
    --rem-charcoal-btn: #3E4752;
    --rem-charcoal-hover: #2E353E;
    --rem-taupe: #9C8A6E;
    --rem-ink: #141619;
    --rem-muted: #6C7077;
    --rem-line-filter: rgba(255, 255, 255, 0.16);
    --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-display: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body.rem-prp-body {
    margin: 0;
    background-color: var(--rem-cream);
    color: var(--rem-ink);
    font-family: var(--font-sans);
    -webkit-font-smoothing: antialiased;
    line-height: 1.55;
}

img {
    display: block;
    max-width: 100%;
}

a {
    color: inherit;
    text-decoration: none;
}

button,
select {
    font-family: inherit;
}

button {
    cursor: pointer;
}

.is-hidden {
    display: none !important;
}

.rem-prp-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

.rem-prp-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 2.5rem;
}

/* --------------------------------------------------------------------------
   1. Header & Hero (prperty.jpg)
   -------------------------------------------------------------------------- */
.rem-prp-hero {
    position: relative;
    min-height: 390px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background-image: url('https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1800&q=85');
    background-size: cover;
    background-position: center 45%;
    color: #FFFFFF;
}

.rem-prp-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(17, 20, 24, 0.88) 0%,
        rgba(22, 26, 31, 0.56) 55%,
        rgba(17, 20, 24, 0.72) 100%
    );
    pointer-events: none;
}

.rem-prp-navbar {
    position: relative;
    z-index: 20;
    padding: 1.25rem 0;
}

.rem-prp-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}

.rem-prp-logo {
    display: inline-flex;
    flex-direction: column;
    line-height: 1;
}

.rem-prp-logo-main {
    font-family: var(--font-display);
    font-size: 1.65rem;
    font-weight: 300;
    letter-spacing: 0.14em;
    color: #FFFFFF;
}

.rem-prp-logo-sub {
    font-size: 0.43rem;
    letter-spacing: 0.18em;
    color: rgba(255, 255, 255, 0.75);
    margin-top: 0.25rem;
    text-transform: uppercase;
}

.rem-prp-nav-links {
    display: flex;
    align-items: center;
    gap: 2.1rem;
}

.rem-prp-nav-link {
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.8);
    transition: color 0.2s ease;
    padding-bottom: 0.2rem;
}

.rem-prp-nav-link:hover,
.rem-prp-nav-link.is-active {
    color: #FFFFFF;
}

.rem-prp-nav-link.is-active {
    border-bottom: 1px solid rgba(255, 255, 255, 0.85);
}

.rem-prp-nav-actions {
    display: flex;
    align-items: center;
    gap: 1.4rem;
}

.rem-prp-lang {
    position: relative;
}

.rem-prp-lang-btn {
    background: transparent;
    border: 0;
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem;
}

.rem-prp-caret {
    font-size: 0.6rem;
}

.rem-prp-lang-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 0.5rem);
    min-width: 96px;
    background: #1B2026;
    border: 1px solid rgba(255, 255, 255, 0.14);
    list-style: none;
    margin: 0;
    padding: 0.35rem 0;
    display: none;
    z-index: 30;
}

.rem-prp-lang-menu.is-open {
    display: block;
}

.rem-prp-lang-menu button {
    width: 100%;
    text-align: left;
    background: transparent;
    border: 0;
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.75rem;
    padding: 0.45rem 0.85rem;
}

.rem-prp-lang-menu button:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
}

.rem-prp-btn-glass {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #FFFFFF;
    font-size: 0.64rem;
    font-weight: 500;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    padding: 0.75rem 1.35rem;
    transition: background-color 0.2s ease, border-color 0.2s ease;
}

.rem-prp-btn-glass:hover {
    background: rgba(255, 255, 255, 0.24);
    border-color: rgba(255, 255, 255, 0.35);
}

.rem-prp-mobile-toggle {
    display: none;
    flex-direction: column;
    gap: 5px;
    background: transparent;
    border: 0;
    padding: 4px;
}

.rem-prp-mobile-toggle span {
    width: 22px;
    height: 1.5px;
    background: #FFFFFF;
}

.rem-prp-hero-content {
    position: relative;
    z-index: 10;
    padding-top: 1.5rem;
    padding-bottom: 3.75rem;
}

.rem-prp-eyebrow {
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--rem-taupe);
    margin: 0 0 0.75rem;
}

.rem-prp-eyebrow--light {
    color: rgba(255, 255, 255, 0.72);
}

.rem-prp-hero-title {
    font-family: var(--font-display);
    font-size: clamp(2.15rem, 4vw, 3.1rem);
    font-weight: 400;
    line-height: 1.12;
    letter-spacing: -0.02em;
    max-width: 560px;
    margin: 0 0 0.85rem;
}

.rem-prp-hero-sub {
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.78);
    margin: 0;
}

/* --------------------------------------------------------------------------
   2. Audience Selector & Filter Bar (prperty.jpg)
   -------------------------------------------------------------------------- */
.rem-prp-selector-band {
    padding: 3.25rem 0 2.5rem;
    background-color: var(--rem-cream);
}

.rem-prp-selector-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 2.25rem;
}

.rem-prp-mode-card {
    text-align: left;
    padding: 2rem 2.25rem;
    border: 1px solid #DFD8C8;
    background-color: transparent;
    color: var(--rem-ink);
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.rem-prp-mode-card.is-active {
    background-color: #161A20;
    border-color: #161A20;
    color: #FFFFFF;
}

.rem-prp-mode-title {
    font-family: var(--font-display);
    font-size: 1.45rem;
    font-weight: 500;
    margin: 0 0 0.45rem;
}

.rem-prp-mode-desc {
    font-size: 0.76rem;
    color: var(--rem-muted);
    margin: 0;
}

.rem-prp-mode-card.is-active .rem-prp-mode-desc {
    color: rgba(255, 255, 255, 0.68);
}

.rem-prp-filter-bar {
    background-color: var(--rem-filter-bg);
    color: #FFFFFF;
    padding: 2.35rem 0 2.5rem;
}

.rem-prp-filter-form {
    display: flex;
    flex-direction: column;
    gap: 1.75rem;
}

.rem-prp-filter-row {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 2rem;
}

.rem-prp-select {
    width: 100%;
    background-color: transparent;
    border: 0;
    border-bottom: 1px solid var(--rem-line-filter);
    padding: 0.55rem 0;
    font-size: 0.72rem;
    color: rgba(255, 255, 255, 0.85);
    cursor: pointer;
}

.rem-prp-select option {
    background-color: #181C22;
    color: #FFFFFF;
}

.rem-prp-select:focus {
    outline: none;
    border-bottom-color: rgba(255, 255, 255, 0.65);
}

.rem-prp-filter-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1.75rem;
}

.rem-prp-btn-search {
    background-color: var(--rem-charcoal-btn);
    color: #FFFFFF;
    border: 0;
    font-size: 0.6rem;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    padding: 0.85rem 2.35rem;
    transition: background-color 0.2s ease;
}

.rem-prp-btn-search:hover {
    background-color: var(--rem-charcoal-hover);
}

.rem-prp-btn-clear {
    background: transparent;
    border: 0;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.6rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.5rem 0.25rem;
}

.rem-prp-btn-clear:hover {
    color: #FFFFFF;
}

/* --------------------------------------------------------------------------
   3. 6-Card Owner Grid (p2.jpg) & Listings Grid
   -------------------------------------------------------------------------- */
.rem-prp-cards-section {
    padding: 5.25rem 0 5.75rem;
    background-color: var(--rem-cream);
}

.rem-prp-owner-grid,
.rem-prp-listings-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 3.5rem 2.5rem;
}

.rem-prp-owner-card,
.rem-prp-listing-card {
    display: flex;
    flex-direction: column;
}

.rem-prp-card-img-wrap {
    width: 100%;
    aspect-ratio: 1 / 1.04;
    overflow: hidden;
    background-color: #E7E1D6;
    margin-bottom: 1.35rem;
}

.rem-prp-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.55s ease;
}

.rem-prp-card-img-wrap:hover .rem-prp-card-img {
    transform: scale(1.03);
}

.rem-prp-card-eyebrow {
    font-size: 0.56rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: #9A886D;
    margin: 0 0 0.5rem;
}

.rem-prp-card-title {
    font-family: var(--font-display);
    font-size: 1.38rem;
    font-weight: 400;
    line-height: 1.24;
    color: var(--rem-ink);
    margin: 0 0 0.45rem;
}

.rem-prp-card-price {
    font-size: 0.78rem;
    font-weight: 500;
    color: #2A2D32;
    margin: 0 0 0.35rem;
}

.rem-prp-card-summary {
    font-size: 0.72rem;
    color: #8A867E;
    margin: 0 0 1.45rem;
}

.rem-prp-card-link {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    font-size: 0.58rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--rem-ink);
    transition: color 0.2s ease;
}

.rem-prp-card-link:hover {
    color: var(--rem-taupe);
}

.rem-prp-link-dash {
    color: #A69478;
}

.rem-prp-filter-status {
    margin: 2rem 0 0;
    font-size: 0.78rem;
    color: var(--rem-muted);
}

/* --------------------------------------------------------------------------
   4. For Property Owners CTA Banner (p3.jpg)
   -------------------------------------------------------------------------- */
.rem-prp-owners-cta {
    position: relative;
    background-image: url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1800&q=85');
    background-size: cover;
    background-position: center;
    color: #FFFFFF;
    padding: 5.5rem 0;
}

.rem-prp-owners-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(15, 19, 25, 0.84) 0%,
        rgba(20, 25, 32, 0.65) 58%,
        rgba(15, 19, 25, 0.78) 100%
    );
    pointer-events: none;
}

.rem-prp-owners-grid {
    position: relative;
    z-index: 10;
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(280px, 0.62fr);
    gap: 3rem;
    align-items: center;
}

.rem-prp-short-rule {
    display: block;
    width: 1.5rem;
    height: 1px;
    background-color: rgba(255, 255, 255, 0.45);
    margin: 0.75rem 0 1.35rem;
}

.rem-prp-owners-title {
    font-family: var(--font-display);
    font-size: clamp(2rem, 3.6vw, 2.85rem);
    font-weight: 400;
    line-height: 1.14;
    letter-spacing: -0.02em;
    max-width: 440px;
    margin: 0 0 1rem;
}

.rem-prp-owners-copy {
    font-size: 0.82rem;
    line-height: 1.62;
    color: rgba(255, 255, 255, 0.84);
    max-width: 450px;
    margin: 0 0 2.5rem;
}

.rem-prp-owners-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 1.6rem;
    font-size: 0.58rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.75);
}

.rem-prp-owners-card {
    background: rgba(23, 29, 38, 0.84);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    padding: 2rem 1.85rem;
}

.rem-prp-list-label {
    font-size: 0.6rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.78);
    margin: 0 0 1rem;
}

.rem-prp-btn-list {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    background-color: #4A5462;
    color: #FFFFFF;
    font-size: 0.62rem;
    font-weight: 500;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.9rem 1.5rem;
    margin-bottom: 1.45rem;
    transition: background-color 0.2s ease;
}

.rem-prp-btn-list:hover {
    background-color: #5A6677;
}

.rem-prp-phone-block {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.rem-prp-phone-caption {
    font-size: 0.65rem;
    color: rgba(255, 255, 255, 0.58);
}

.rem-prp-phone-link {
    font-size: 0.92rem;
    font-weight: 500;
    color: #FFFFFF;
}

/* --------------------------------------------------------------------------
   5. Footer (p3.jpg)
   -------------------------------------------------------------------------- */
.rem-prp-footer {
    background-color: var(--rem-dark-bg);
    color: #FFFFFF;
    padding: 4.5rem 0 2.5rem;
}

.rem-prp-footer-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1.2fr 1.1fr;
    gap: 2.5rem;
    padding-bottom: 4rem;
}

.rem-prp-footer-tagline {
    font-size: 0.78rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.62);
    max-width: 265px;
    margin: 1.15rem 0 0;
}

.rem-prp-footer-heading {
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
    margin: 0 0 1.1rem;
}

.rem-prp-footer-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.78);
}

.rem-prp-footer-list a:hover {
    color: #FFFFFF;
}

.rem-prp-footer-bottom {
    padding-top: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.45);
}

.rem-prp-footer-bottom a {
    color: rgba(255, 255, 255, 0.68);
}

/* --------------------------------------------------------------------------
   6. Reveal & Responsive Breakpoints
   -------------------------------------------------------------------------- */
[data-reveal] {
    opacity: 0;
    transform: translateY(14px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

[data-reveal].is-visible {
    opacity: 1;
    transform: translateY(0);
}

@media (max-width: 1024px) {
    .rem-prp-filter-row {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .rem-prp-owner-grid,
    .rem-prp-listings-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .rem-prp-owners-grid {
        grid-template-columns: 1fr;
    }

    .rem-prp-footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .rem-prp-container {
        padding: 0 1.35rem;
    }

    .rem-prp-mobile-toggle {
        display: flex;
    }

    .rem-prp-nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #181D23;
        flex-direction: column;
        align-items: flex-start;
        padding: 1.25rem 1.5rem;
        gap: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .rem-prp-nav-links.is-open {
        display: flex;
    }

    .rem-prp-selector-grid,
    .rem-prp-filter-row,
    .rem-prp-owner-grid,
    .rem-prp-listings-grid,
    .rem-prp-footer-grid {
        grid-template-columns: 1fr;
    }
}