<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us — REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM About CSS --}}
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
</head>
<body class="rem-about-body">

    @php
        $valuesList =$values ?? [
            [
                'title'       => 'Trust',
                'description' => 'Every owner who hands us their property expects care. We treat that as the standard.',
            ],
            [
                'title'       => 'Professionalism',
                'description' => 'Clear processes, prepared paperwork, careful coordination and predictable communication.',
            ],
            [
                'title'       => 'Transparency',
                'description' => 'Clear pricing, honest scoping and reporting you can use to make decisions.',
            ],
            [
                'title'       => 'Reliability',
                'description' => 'A single point of contact and consistent service across every property.',
            ],
        ];

        $pillarsList =$pillars ?? [
            [
                'label' => 'MISSION',
                'text'  => 'Trusted property management for owners, investors and growing portfolios in Skopje and the surrounding region.',
            ],
            [
                'label' => 'VISION',
                'text'  => 'To become the most trusted property management company in Skopje and the surrounding region.',
            ],
            [
                'label' => 'APPROACH',
                'text'  => 'Diaspora-friendly, with remote onboarding for owners abroad.',
            ],
            [
                'label' => 'COMMITMENT',
                'text'  => 'Operational excellence, transparency and long-term relationships.',
            ],
        ];
    @endphp

    {{-- =====================================================================
         1. HEADER + HERO SECTION (about1.jpg)
    ====================================================================== --}}
    <section class="rem-about-hero">
        <div class="rem-about-hero-overlay"></div>

        <header class="rem-about-navbar">
            <div class="rem-about-container rem-about-nav-inner">
                <a href="{{ url('/') }}" class="rem-about-logo" aria-label="REM Real Estate Management">
                    <span class="rem-about-logo-main">REM</span>
                    <span class="rem-about-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-about-nav-links" id="remAboutNavLinks">
                    <a href="{{ url('/about') }}" class="rem-about-nav-link is-active">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-about-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-about-nav-link">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-about-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-about-nav-link">Contact</a>
                </nav>

                <div class="rem-about-nav-actions">
                    <div class="rem-about-lang" id="remAboutLang">
                        <button type="button" class="rem-about-lang-btn" id="remAboutLangBtn" aria-expanded="false">
                            <span id="remAboutCurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-about-caret">&#9662;</span>
                        </button>
                        <ul class="rem-about-lang-menu" id="remAboutLangMenu">
                            <li><button type="button" data-lang="EN">EN — English</button></li>
                            <li><button type="button" data-lang="MK">MK — Македонски</button></li>
                            <li><button type="button" data-lang="SQ">SQ — Shqip</button></li>
                        </ul>
                    </div>

                    <button type="button" class="rem-about-btn-glass" data-open-consultation="Property Consultation">
                        INQUIRE NOW
                    </button>

                    <button type="button" class="rem-about-mobile-toggle" id="remAboutMobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-about-container rem-about-hero-content">
            <p class="rem-about-eyebrow rem-about-eyebrow--light">ABOUT US</p>
            <h1 class="rem-about-hero-title">Property, looked after properly.</h1>
            <p class="rem-about-hero-subtitle">
                From the first walk-through to long-term operation, REM handles every stage so your property runs the way it should.
            </p>
        </div>
    </section>

    {{-- =====================================================================
         2. OUR VALUES SECTION (about1.jpg)
    ====================================================================== --}}
    <section class="rem-about-values">
        <div class="rem-about-container">
            <p class="rem-about-eyebrow">OUR VALUES</p>
            <h2 class="rem-about-values-heading">What we hold ourselves to.</h2>

            <div class="rem-about-values-grid">
                @foreach ($valuesList as$value)
                    <article class="rem-about-value-card" data-reveal>
                        <h3 class="rem-about-value-title">{{ $value['title'] }}</h3>
                        <p class="rem-about-value-desc">{{ $value['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. OUR MISSION SECTION (a2.png)
    ====================================================================== --}}
    <section class="rem-about-mission">
        <div class="rem-about-container rem-about-mission-inner">
            {{-- Left Architectural Office Image --}}
            <div class="rem-about-mission-media" data-reveal>
                <img
                    src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=85"
                    alt="Executive office overlooking city skyline"
                    class="rem-about-mission-img"
                    loading="lazy"
                >
            </div>

            {{-- Right Mission / Vision / Approach / Commitment --}}
            <div class="rem-about-mission-content" data-reveal>
                <p class="rem-about-eyebrow rem-about-eyebrow--gold">OUR MISSION</p>
                <h2 class="rem-about-mission-heading">Peace of mind for every owner.</h2>

                <div class="rem-about-pillars">
                    @foreach ($pillarsList as$pillar)
                        <div class="rem-about-pillar">
                            <h3 class="rem-about-pillar-label">{{ $pillar['label'] }}</h3>
                            <p class="rem-about-pillar-text">{{ $pillar['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         4. CONSULTATION CTA BANNER (a3.jpg)
    ====================================================================== --}}
    <section class="rem-about-cta-banner">
        <div class="rem-about-cta-overlay"></div>

        <div class="rem-about-container rem-about-cta-inner">
            <div class="rem-about-cta-left">
                <p class="rem-about-eyebrow rem-about-eyebrow--light rem-about-eyebrow--line">START A CONVERSATION</p>
                <h2 class="rem-about-cta-title">Let’s talk about your property.</h2>
                <p class="rem-about-cta-text">
                    Whether you live in Skopje or abroad, tell us what you own and what you need. You get one point of contact and clear next steps.
                </p>

                <ul class="rem-about-cta-bullets">
                    <li>ONE POINT OF CONTACT</li>
                    <li>DIASPORA-FRIENDLY</li>
                    <li>REMOTE ONBOARDING</li>
                </ul>
            </div>

            <div class="rem-about-cta-card">
                <p class="rem-about-cta-card-label">BOOK A CONSULTATION</p>

                <button
                    type="button"
                    class="rem-about-btn-glass rem-about-btn-glass--full"
                    data-open-consultation="Consultation — About Page"
                >
                    INQUIRE NOW
                </button>

                <div class="rem-about-cta-phone-wrap">
                    <span class="rem-about-cta-phone-hint">Prefer to talk?</span>
                    <a href="tel:+38970886624" class="rem-about-cta-phone">+389 70 886 624</a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (a3.jpg)
    ====================================================================== --}}
    <footer class="rem-about-footer">
        <div class="rem-about-container">
            <div class="rem-about-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-about-logo">
                        <span class="rem-about-logo-main">REM</span>
                        <span class="rem-about-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-about-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-about-footer-heading">EXPLORE</h3>
                    <ul class="rem-about-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-about-footer-heading">SERVICES</h3>
                    <ul class="rem-about-footer-list">
                        <li><a href="{{ url('/services#furnishing') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services#rendering') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services#unoccupied-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services#short-term-rental') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services#selling-plots') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services#cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-about-footer-heading">CONTACT</h3>
                    <ul class="rem-about-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_