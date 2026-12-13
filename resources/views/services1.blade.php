<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service I — Furnishing / Renovating | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service I CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv1.css') }}">
</head>
<body class="rem-sv1-body">

    @php
        $includesList =$includes ?? [
            'Interior planning and sourcing',
            'Supplier coordination',
            'On-site setup and styling',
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
         1. HEADER + HERO SECTION (sv1.jpg)
    ====================================================================== --}}
    <section class="rem-sv1-hero">
        <div class="rem-sv1-hero-overlay"></div>

        <header class="rem-sv1-navbar">
            <div class="rem-sv1-container rem-sv1-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv1-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv1-logo-main">REM</span>
                    <span class="rem-sv1-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv1-nav-links" id="remSv1NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv1-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv1-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv1-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv1-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv1-nav-link">Contact</a>
                </nav>

                <div class="rem-sv1-nav-actions">
                    <div class="rem-sv1-lang" id="remSv1Lang">
                        <button type="button" class="rem-sv1-lang-btn" id="remSv1LangBtn" aria-expanded="false">
                            <span id="remSv1CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv1-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv1-lang-menu" id="remSv1LangMenu">
                            <li><button type="button" data-lang="EN">EN — English</button></li>
                            <li><button type="button" data-lang="MK">MK — Македонски</button></li>
                            <li><button type="button" data-lang="SQ">SQ — Shqip</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv1-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv1-mobile-toggle" id="remSv1MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv1-container rem-sv1-hero-content">
            <p class="rem-sv1-eyebrow rem-sv1-eyebrow--light">SERVICE I</p>
            <h1 class="rem-sv1-hero-title">Furnishing / Renovating</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / KITCHEN PHOTO / CTA (sv1.jpg)
    ====================================================================== --}}
    <section class="rem-sv1-overview">
        <div class="rem-sv1-container rem-sv1-overview-grid">
            {{-- Left Column: Description & Kitchen Image --}}
            <div class="rem-sv1-overview-left">
                <p class="rem-sv1-eyebrow">THE SERVICE</p>
                <p class="rem-sv1-service-lead">
                    From design direction to delivery, REM coordinates the full furnishing or renovating process so your property is move-in or rental ready without you lifting a finger.
                </p>

                <div class="rem-sv1-kitchen-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1200&q=85"
                        alt