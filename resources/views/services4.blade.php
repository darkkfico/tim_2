<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service IV — Short-Term Rental Management | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service IV CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv4.css') }}">
</head>
<body class="rem-sv4-body">

    @php
        $includesList = $includes ?? [
            'Professional listing management',
            'Multi-platform booking distribution',
            'Guest communication and support',
            'Check-in, check-out, and turnover coordination',
            'Performance tracking and reporting',
            'Guest issues and emergencies',
            'Damage assessment and resolution support',
            'Ongoing property oversight and care',
        ];

        $benefitsList = $benefits ?? [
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

        $stepsList = $steps ?? [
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
         1. HEADER + HERO SECTION (service 4 -1.jpg)
    ====================================================================== --}}
    <section class="rem-sv4-hero">
        <div class="rem-sv4-hero-overlay"></div>

        <header class="rem-sv4-navbar">
            <div class="rem-sv4-container rem-sv4-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv4-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv4-logo-main">REM</span>
                    <span class="rem-sv4-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv4-nav-links" id="remSv4NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv4-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv4-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv4-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv4-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv4-nav-link">Contact</a>
                </nav>

                <div class="rem-sv4-nav-actions">
                    <div class="rem-sv4-lang" id="remSv4Lang">
                        <button type="button" class="rem-sv4-lang-btn" id="remSv4LangBtn" aria-expanded="false">
                            <span id="remSv4CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv4-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv4-lang-menu" id="remSv4LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv4-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv4-mobile-toggle" id="remSv4MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv4-container rem-sv4-hero-content">
            <p class="rem-sv4-eyebrow rem-sv4-eyebrow--light">SERVICE IV</p>
            <h1 class="rem-sv4-hero-title">Short-Term Rental Management</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / LOFT PHOTO / CTA (service 4 -1.jpg)
    ====================================================================== --}}
    <section class="rem-sv4-overview">
        <div class="rem-sv4-container rem-sv4-overview-grid">
            {{-- Left Column: Description & Loft Image --}}
            <div class="rem-sv4-overview-left">
                <p class="rem-sv4-eyebrow">THE SERVICE</p>
                <p class="rem-sv4-service-lead">
                    You keep 70% of every booking. REM handles every aspect of the rental process while you enjoy passive income.
                </p>

                <div class="rem-sv4-loft-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85"
                        alt="Bright open-plan loft apartment managed for short-term rentals"
                        class="rem-sv4-loft-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv4-overview-right">
                <p class="rem-sv4-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv4-includes-list">
                    @foreach ($includesList as $item)
                        <li class="rem-sv4-includes-item">
                            <span class="rem-sv4-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv4-book-wrap">
                    <button
                        type="button"
                        class="rem-sv4-btn-charcoal"
                        id="remSv4BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (service4 -2.png)
    ====================================================================== --}}
    <section class="rem-sv4-benefits">
        <div class="rem-sv4-container rem-sv4-three-grid">
            @foreach ($benefitsList as $benefit)
                <article class="rem-sv4-benefit-item" data-reveal>
                    <p class="rem-sv4-eyebrow rem-sv4-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv4-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv4-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv4-steps">
        <div class="rem-sv4-container rem-sv4-three-grid">
            @foreach ($stepsList as $step)
                <article class="rem-sv4-step-item" data-reveal>
                    <h2 class="rem-sv4-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv4-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m" (service4 -2.png)
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv4-request">
        <div class="rem-sv4-watermark" aria-hidden="true">m</div>

        <div class="rem-sv4-container rem-sv4-request-grid">
            {{-- Left Heading --}}
            <div class="rem-sv4-request-left">
                <p class="rem-sv4-eyebrow rem-sv4-eyebrow--muted">REQUEST A SERVICE</p>
                <h2 class="rem-sv4-request-title">Request Short-Term Rental Management.</h2>
            </div>

            {{-- Right Form --}}
            <div class="rem-sv4-request-right">
                @if (session('service_request_success'))
                    <div class="rem-sv4-alert rem-sv4-alert--success">
                        {{ session('service_request_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-sv4-alert rem-sv4-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('services.request.store') ?? url('/services/short-term-rental-management/request') }}"
                    method="POST"
                    id="remSv4RequestForm"
                    class="rem-sv4-form"
                >
                    @csrf

                    <div class="rem-sv4-field">
                        <label for="sv4_full_name" class="rem-sv4-sr-only">Full Name</label>
                        <input
                            id="sv4_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-sv4-input"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_email" class="rem-sv4-sr-only">Email</label>
                        <input
                            id="sv4_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email"
                            class="rem-sv4-input"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_phone" class="rem-sv4-sr-only">Phone Number</label>
                        <input
                            id="sv4_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-sv4-input"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_selected_service" class="rem-sv4-sr-only">Selected Service</label>
                        <input
                            id="sv4_selected_service"
                            name="selected_service"
                            type="text"
                            readonly
                            value="{{ old('selected_service', 'Selected Service: Short-Term Rental Management  (preselected)') }}"
                            class="rem-sv4-input rem-sv4-input--preselected"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_property_info" class="rem-sv4-sr-only">Property Information</label>
                        <input
                            id="sv4_property_info"
                            name="property_info"
                            type="text"
                            value="{{ old('property_info') }}"
                            placeholder="Property Information (if relevant)"
                            class="rem-sv4-input"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_additional_req" class="rem-sv4-sr-only">Additional Requirements</label>
                        <input
                            id="sv4_additional_req"
                            name="additional_requirements"
                            type="text"
                            value="{{ old('additional_requirements') }}"
                            placeholder="Additional Requirements"
                            class="rem-sv4-input"
                        >
                    </div>

                    <div class="rem-sv4-field">
                        <label for="sv4_message" class="rem-sv4-sr-only">Message</label>
                        <textarea
                            id="sv4_message"
                            name="message"
                            rows="2"
                            placeholder="Message"
                            class="rem-sv4-input rem-sv4-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-sv4-submit-wrap">
                        <button type="submit" class="rem-sv4-btn-submit">
                            SUBMIT REQUEST
                        </button>
                    </div>

                    <p class="rem-sv4-feedback" id="remSv4FormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (norma;l.png)
    ====================================================================== --}}
    <footer class="rem-sv4-footer">
        <div class="rem-sv4-container">
            <div class="rem-sv4-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-sv4-logo">
                        <span class="rem-sv4-logo-main">REM</span>
                        <span class="rem-sv4-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-sv4-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-sv4-footer-heading">EXPLORE</h3>
                    <ul class="rem-sv4-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv4-footer-heading">SERVICES</h3>
                    <ul class="rem-sv4-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services#selling-plots') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services#cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv4-footer-heading">CONTACT</h3>
                    <ul class="rem-sv4-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-sv4-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Service IV JavaScript --}}
    <script src="{{ asset('js/sv4.js') }}"></script>
</body>
</html>