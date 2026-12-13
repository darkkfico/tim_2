<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service V — Long-Term Rent Management | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service V CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv5.css') }}">
</head>
<body class="rem-sv5-body">

    @php
        $includesList =$includes ?? [
            'Tenant communication and support',
            'Coordination of maintenance and repairs',
            'Utility bill management',
            'Rent collection and payment handling',
            'Handling tenant requests and issues',
            'Regular updates to the property owner',
            'Complete day-to-day rental management',
        ];

        $benefitsList =$benefits ?? [
            [
                'label' => 'BENEFIT',
                'title' => 'Peace of mind',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
            [
                'label' => 'BENEFIT',
                'title' => 'One point of contact',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
            [
                'label' => 'BENEFIT',
                'title' => 'Clear reporting',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
        ];

        $stepsList =$steps ?? [
            [
                'title' => 'Request the service',
                'copy'  => '[Placeholder step description]',
            ],
            [
                'title' => 'Consultation and scope',
                'copy'  => '[Placeholder step description]',
            ],
            [
                'title' => 'Delivery and updates',
                'copy'  => '[Placeholder step description]',
            ],
        ];
    @endphp

    {{-- =====================================================================
         1. HEADER + HERO SECTION (servise5.jpg)
    ====================================================================== --}}
    <section class="rem-sv5-hero">
        <div class="rem-sv5-hero-overlay"></div>

        <header class="rem-sv5-navbar">
            <div class="rem-sv5-container rem-sv5-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv5-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv5-logo-main">REM</span>
                    <span class="rem-sv5-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv5-nav-links" id="remSv5NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv5-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv5-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv5-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv5-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv5-nav-link">Contact</a>
                </nav>

                <div class="rem-sv5-nav-actions">
                    <div class="rem-sv5-lang" id="remSv5Lang">
                        <button type="button" class="rem-sv5-lang-btn" id="remSv5LangBtn" aria-expanded="false">
                            <span id="remSv5CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv5-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv5-lang-menu" id="remSv5LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv5-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv5-mobile-toggle" id="remSv5MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv5-container rem-sv5-hero-content">
            <p class="rem-sv5-eyebrow rem-sv5-eyebrow--light">SERVICE V</p>
            <h1 class="rem-sv5-hero-title">Long-Term Rent Management</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / LIVING ROOM PHOTO / CTA (servise5.jpg)
    ====================================================================== --}}
    <section class="rem-sv5-overview">
        <div class="rem-sv5-container rem-sv5-overview-grid">
            {{-- Left Column: Description & Apartment Image --}}
            <div class="rem-sv5-overview-left">
                <p class="rem-sv5-eyebrow">THE SERVICE</p>
                <p class="rem-sv5-service-lead">
                    Once your apartment is rented, REM takes care of the entire rental process for a fixed €50/month subscription and becomes the main point of contact for your tenants.
                </p>

                <div class="rem-sv5-room-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85"
                        alt="Sunlit living space in a long-term managed apartment"
                        class="rem-sv5-room-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv5-overview-right">
                <p class="rem-sv5-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv5-includes-list">
                    @foreach ($includesList as$item)
                        <li class="rem-sv5-includes-item">
                            <span class="rem-sv5-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv5-book-wrap">
                    <button
                        type="button"
                        class="rem-sv5-btn-charcoal"
                        id="remSv5BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (service5 2.png)
    ====================================================================== --}}
    <section class="rem-sv5-benefits">
        <div class="rem-sv5-container rem-sv5-three-grid">
            @foreach ($benefitsList as$benefit)
                <article class="rem-sv5-benefit-item" data-reveal>
                    <p class="rem-sv5-eyebrow rem-sv5-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv5-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv5-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv5-steps">
        <div class="rem-sv5-container rem-sv5-three-grid">
            @foreach ($stepsList as$step)
                <article class="rem-sv5-step-item" data-reveal>
                    <h2 class="rem-sv5-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv5-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m" (service5 2.png)
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv5-request">
        <div class="rem-sv5-watermark" aria-hidden="true">m</div>

        <div class="rem-sv5-container rem-sv5-request-grid">
            {{--