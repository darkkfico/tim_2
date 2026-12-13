/* ==========================================================================
   REM Real Estate Management — Book a Meeting Page (calendar.blade.php)
   ========================================================================== */

:root {
    --rem-cream: #FAF6EE;
    --rem-cal-panel: #E3DAC8;
    --rem-dark-bg: #0D0F13;
    --rem-header-bg: #25292F;
    --rem-charcoal-btn: #3E4752;
    --rem-charcoal-hover: #2E353E;
    --rem-taupe: #9C8A6E;
    --rem-ink: #141619;
    --rem-muted: #6C7077;
    --rem-line-input: #DDD6C8;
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

body.rem-cal-body {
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
input,
select,
textarea {
    font-family: inherit;
}

button {
    cursor: pointer;
}

.rem-cal-sr-only {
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

.rem-cal-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding: 0 2.5rem;
}

/* --------------------------------------------------------------------------
   1. Top Header Bar (calendar1.png)
   -------------------------------------------------------------------------- */
.rem-cal-header {
    position: relative;
    z-index: 20;
    background-color: var(--rem-header-bg);
    color: #FFFFFF;
    padding: 1.15rem 0;
}

.rem-cal-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}

.rem-cal-logo {
    display: inline-flex;
    flex-direction: column;
    line-height: 1;
}

.rem-cal-logo-main {
    font-family: var(--font-display);
    font-size: 1.65rem;
    font-weight: 300;
    letter-spacing: 0.14em;
    color: #FFFFFF;
}

.rem-cal-logo-sub {
    font-size: 0.43rem;
    letter-spacing: 0.18em;
    color: rgba(255, 255, 255, 0.75);
    margin-top: 0.25rem;
    text-transform: uppercase;
}

.rem-cal-nav-links {
    display: flex;
    align-items: center;
    gap: 2.1rem;
}

.rem-cal-nav-link {
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.78);
    transition: color 0.2s ease;
}

.rem-cal-nav-link:hover {
    color: #FFFFFF;
}

.rem-cal-nav-actions {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}

.rem-cal-lang {
    position: relative;
}

.rem-cal-lang-btn {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.72rem;
    letter-spacing: 0.08em;
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.48rem 0.75rem;
}

.rem-cal-caret {
    font-size: 0.6rem;
}

.rem-cal-lang-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 0.4rem);
    min-width: 96px;
    background: #1B2026;
    border: 1px solid rgba(255, 255, 255, 0.14);
    list-style: none;
    margin: 0;
    padding: 0.35rem 0;
    display: none;
    z-index: 30;
}

.rem-cal-lang-menu.is-open {
    display: block;
}

.rem-cal-lang-menu button {
    width: 100%;
    text-align: left;
    background: transparent;
    border: 0;
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.75rem;
    padding: 0.45rem 0.85rem;
}

.rem-cal-lang-menu button:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
}

.rem-cal-btn-header {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #3E4752;
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    font-size: 0.62rem;
    font-weight: 500;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.75rem 1.35rem;
    transition: background-color 0.2s ease;
}

.rem-cal-btn-header:hover {
    background-color: #4D5866;
}

.rem-cal-mobile-toggle {
    display: none;
    flex-direction: column;
    gap: 5px;
    background: transparent;
    border: 0;
    padding: 4px;
}

.rem-cal-mobile-toggle span {
    width: 22px;
    height: 1.5px;
    background: #FFFFFF;
}

/* --------------------------------------------------------------------------
   2. Main Booking Split Section (calendar1.png)
   -------------------------------------------------------------------------- */
.rem-cal-main {
    padding: 5.25rem 0 6rem;
    background-color: var(--rem-cream);
}

.rem-cal-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
    gap: 4.75rem;
    align-items: start;
}

.rem-cal-eyebrow {
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--rem-taupe);
    margin: 0 0 0.85rem;
}

.rem-cal-heading {
    font-family: var(--font-display);
    font-size: clamp(2.2rem, 3.8vw, 3.1rem);
    font-weight: 400;
    line-height: 1.1;
    letter-spacing: -0.025em;
    color: var(--rem-ink);
    margin: 0 0 1rem;
}

.rem-cal-subcopy {
    font-size: 0.8rem;
    color: var(--rem-muted);
    margin: 0 0 2.5rem;
}

.rem-cal-photo-wrap {
    width: 100%;
    max-width: 475px;
    aspect-ratio: 4 / 4.35;
    overflow: hidden;
    background-color: #E7E1D6;
}

.rem-cal-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.rem-cal-photo-wrap:hover .rem-cal-photo {
    transform: scale(1.02);
}

/* Form & Inputs */
.rem-cal-form {
    display: flex;
    flex-direction: column;
    gap: 1.65rem;
    max-width: 540px;
}

.rem-cal-input {
    width: 100%;
    background: transparent;
    border: 0;
    border-bottom: 1px solid var(--rem-line-input);
    padding: 0.65rem 0;
    font-size: 0.78rem;
    color: var(--rem-ink);
    transition: border-color 0.2s ease;
}

.rem-cal-input::placeholder {
    color: #9E988E;
}

.rem-cal-input:focus {
    outline: none;
    border-bottom-color: var(--rem-ink);
}

.rem-cal-select {
    color: #9E988E;
    cursor: pointer;
}

.rem-cal-select.has-value {
    color: var(--rem-ink);
}

/* Format Buttons (ONLINE / IN PERSON) */
.rem-cal-format-group {
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

.rem-cal-format-btn {
    border: 1px solid #D5CEC0;
    background-color: transparent;
    color: #5A5F66;
    font-size: 0.6rem;
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    padding: 0.75rem 1.35rem;
    transition: all 0.2s ease;
}

.rem-cal-format-btn.is-selected {
    background-color: var(--rem-charcoal-btn);
    border-color: var(--rem-charcoal-btn);
    color: #FFFFFF;
}

/* Calendar Widget */
.rem-cal-widget {
    background-color: var(--rem-cal-panel);
    padding: 1.75rem 1.85rem 1.95rem;
}

.rem-cal-month-title {
    font-family: var(--font-display);
    font-size: 1.15rem;
    font-weight: 500;
    color: var(--rem-ink);
    margin: 0 0 1.35rem;
}

.rem-cal-weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-size: 0.56rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    color: #8E7F67;
    margin-bottom: 0.85rem;
}

.rem-cal-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 0.35rem;
    text-align: center;
}

.rem-cal-day-btn {
    height: 2.35rem;
    border: 0;
    background: transparent;
    font-size: 0.76rem;
    color: var(--rem-ink);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.18s ease, color 0.18s ease;
}

.rem-cal-day-btn:hover:not(:disabled) {
    background-color: rgba(62, 71, 82, 0.14);
}

.rem-cal-day-btn.is-selected {
    background-color: var(--rem-charcoal-btn);
    color: #FFFFFF;
    font-weight: 500;
}

.rem-cal-day-btn:disabled {
    color: rgba(20, 22, 25, 0.28);
    cursor: default;
}

.rem-cal-day-empty {
    height: 2.35rem;
}

/* Time Slots */
.rem-cal-slots {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
    margin-bottom: 0.65rem;
}

.rem-cal-slot-btn {
    border: 1px solid #D8D0C2;
    background: transparent;
    color: #5A5F66;
    font-size: 0.72rem;
    padding: 0.58rem 0.95rem;
    transition: all 0.2s ease;
}

.rem-cal-slot-btn.is-selected {
    background-color: var(--rem-charcoal-btn);
    border-color: var(--rem-charcoal-btn);
    color: #FFFFFF;
}

.rem-cal-timezone {
    font-size: 0.56rem;
    font-weight: 600;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #9E9688;
    margin: 0;
}

.rem-cal-textarea {
    resize: vertical;
    min-height: 44px;
}

.rem-cal-submit-wrap {
    padding-top: 0.35rem;
}

.rem-cal-btn-submit {
    background-color: var(--rem-charcoal-btn);
    color: #FFFFFF;
    border: 0;
    font-size: 0.62rem;
    font-weight: 500;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    padding: 0.95rem 2rem;
    transition: background-color 0.2s ease;
}

.rem-cal-btn-submit:hover {
    background-color: var(--rem-charcoal-hover);
}

.rem-cal-feedback {
    font-size: 0.8rem;
    color: #7D6236;
    margin: 0;
}

.rem-cal-alert {
    max-width: 540px;
    padding: 0.85rem 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.8rem;
}

.rem-cal-alert--success {
    background: rgba(156, 138, 110, 0.16);
    border: 1px solid rgba(156, 138, 110, 0.45);
    color: #3E3425;
}

.rem-cal-alert--error {
    background: rgba(220, 38, 38, 0.1);
    border: 1px solid rgba(220, 38, 38, 0.35);
    color: #991B1B;
}

.rem-cal-alert ul {
    margin: 0;
    padding-left: 1.2rem;
}

/* --------------------------------------------------------------------------
   3. Footer (calendar2.png)
   -------------------------------------------------------------------------- */
.rem-cal-footer {
    background-color: var(--rem-dark-bg);
    color: #FFFFFF;
    padding: 4.5rem 0 2.5rem;
}

.rem-cal-footer-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1.2fr 1.1fr;
    gap: 2.5rem;
    padding-bottom: 4rem;
}

.rem-cal-footer-tagline {
    font-size: 0.78rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.62);
    max-width: 265px;
    margin: 1.15rem 0 0;
}

.rem-cal-footer-heading {
    font-size: 0.62rem;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
    margin: 0 0 1.1rem;
}

.rem-cal-footer-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.78);
}

.rem-cal-footer-list a:hover {
    color: #FFFFFF;
}

.rem-cal-footer-bottom {
    padding-top: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.7rem;
    color: rgba(255, 255, 255, 0.45);
}

.rem-cal-footer-bottom a {
    color: rgba(255, 255, 255, 0.68);
}

/* --------------------------------------------------------------------------
   4. Reveal & Responsive Breakpoints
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
    .rem-cal-grid {
        grid-template-columns: 1fr;
        gap: 3rem;
    }

    .rem-cal-form {
        max-width: 100%;
    }

    .rem-cal-footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .rem-cal-container {
        padding: 0 1.35rem;
    }

    .rem-cal-mobile-toggle {
        display: flex;
    }

    .rem-cal-nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #1B2026;
        flex-direction: column;
        align-items: flex-start;
        padding: 1.25rem 1.5rem;
        gap: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .rem-cal-nav-links.is-open {
        display: flex;
    }

    .rem-cal-footer-grid {
        grid-template-columns: 1fr;
    }
}