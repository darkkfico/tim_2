<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service VIII — Cleaning Services | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service VIII CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv8.css') }}">
</head>
<body class="rem-sv8-body">

    @php
        $includesList = $includes ?? [
            'Deep and regular cleaning',
            'Turnover cleaning between guests',
            'Vetted cleaning teams',
            'Quality checks after every visit',
            'Flexible one-off or recurring schedules',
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
         1. HEADER + HERO SECTION (8-1.jpg)
    ====================================================================== --}}
    <section class="rem-sv8-hero">
        <div class="rem-sv8-hero-overlay"></div>

        <header class="rem-sv8-navbar">
            <div class="rem-sv8-container rem-sv8-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv8-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv8-logo-main">REM</span>
                    <span class="rem-sv8-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv8-nav-links" id="remSv8NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv8-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv8-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv8-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv8-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv8-nav-link">Contact</a>
                </nav>

                <div class="rem-sv8-nav-actions">
                    <div class="rem-sv8-lang" id="remSv8Lang">
                        <button type="button" class="rem-sv8-lang-btn" id="remSv8LangBtn" aria-expanded="false">
                            <span id="remSv8CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv8-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv8-lang-menu" id="remSv8LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv8-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv8-mobile-toggle" id="remSv8MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv8-container rem-sv8-hero-content">
            <p class="rem-sv8-eyebrow rem-sv8-eyebrow--light">SERVICE VIII</p>
            <h1 class="rem-sv8-hero-title">Cleaning Services</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / INTERIOR PHOTO / CTA (8-1.jpg)
    ====================================================================== --}}
    <section class="rem-sv8-overview">
        <div class="rem-sv8-container rem-sv8-overview-grid">
            {{-- Left Column: Description & Evening Room Image --}}
            <div class="rem-sv8-overview-left">
                <p class="rem-sv8-eyebrow">THE SERVICE</p>
                <p class="rem-sv8-service-lead">
                    From regular upkeep to deep cleans and turnover cleaning between guests, REM schedules and supervises vetted cleaning teams.
                </p>

                <div class="rem-sv8-interior-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1600585152220-90363fe7e115?auto=format&fit=crop&w=1200&q=85"
                        alt="Clean, well-kept interior overlooking the city at dusk"
                        class="rem-sv8-interior-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv8-overview-right">
                <p class="rem-sv8-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv8-includes-list">
                    @foreach ($includesList as $item)
                        <li class="rem-sv8-includes-item">
                            <span class="rem-sv8-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv8-book-wrap">
                    <button
                        type="button"
                        class="rem-sv8-btn-charcoal"
                        id="remSv8BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (8-2.png)
    ====================================================================== --}}
    <section class="rem-sv8-benefits">
        <div class="rem-sv8-container rem-sv8-three-grid">
            @foreach ($benefitsList as $benefit)
                <article class="rem-sv8-benefit-item" data-reveal>
                    <p class="rem-sv8-eyebrow rem-sv8-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv8-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv8-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv8-steps">
        <div class="rem-sv8-container rem-sv8-three-grid">
            @foreach ($stepsList as $step)
                <article class="rem-sv8-step-item" data-reveal>
                    <h2 class="rem-sv8-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv8-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m" (8-2.png)
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv8-request">
        <div class="rem-sv8-watermark" aria-hidden="true">m</div>

        <div class="rem-sv8-container rem-sv8-request-grid">
            {{-- Left Heading --}}
            <div class="rem-sv8-request-left">
                <p class="rem-sv8-eyebrow rem-sv8-eyebrow--muted">REQUEST A SERVICE</p>
                <h2 class="rem-sv8-request-title">Request Cleaning Services.</h2>
            </div>

            {{-- Right Form --}}
            <div class="rem-sv8-request-right">
                @if (session('service_request_success'))
                    <div class="rem-sv8-alert rem-sv8-alert--success">
                        {{ session('service_request_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-sv8-alert rem-sv8-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('services.request.store') ?? url('/services/cleaning-services/request') }}"
                    method="POST"
                    id="remSv8RequestForm"
                    class="rem-sv8-form"
                >
                    @csrf

                    <div class="rem-sv8-field">
                        <label for="sv8_full_name" class="rem-sv8-sr-only">Full Name</label>
                        <input
                            id="sv8_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-sv8-input"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_email" class="rem-sv8-sr-only">Email</label>
                        <input
                            id="sv8_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email"
                            class="rem-sv8-input"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_phone" class="rem-sv8-sr-only">Phone Number</label>
                        <input
                            id="sv8_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-sv8-input"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_selected_service" class="rem-sv8-sr-only">Selected Service</label>
                        <input
                            id="sv8_selected_service"
                            name="selected_service"
                            type="text"
                            readonly
                            value="{{ old('selected_service', 'Selected Service: Cleaning Services  (preselected)') }}"
                            class="rem-sv8-input rem-sv8-input--preselected"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_property_info" class="rem-sv8-sr-only">Property Information</label>
                        <input
                            id="sv8_property_info"
                            name="property_info"
                            type="text"
                            value="{{ old('property_info') }}"
                            placeholder="Property Information (if relevant)"
                            class="rem-sv8-input"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_additional_req" class="rem-sv8-sr-only">Additional Requirements</label>
                        <input
                            id="sv8_additional_req"
                            name="additional_requirements"
                            type="text"
                            value="{{ old('additional_requirements') }}"
                            placeholder="Additional Requirements"
                            class="rem-sv8-input"
                        >
                    </div>

                    <div class="rem-sv8-field">
                        <label for="sv8_message" class="rem-sv8-sr-only">Message</label>
                        <textarea
                            id="sv8_message"
                            name="message"
                            rows="2"
                            placeholder="Message"
                            class="rem-sv8-input rem-sv8-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-sv8-submit-wrap">
                        <button type="submit" class="rem-sv8-btn-submit">
                            SUBMIT REQUEST
                        </button>
                    </div>

                    <p class="rem-sv8-feedback" id="remSv8FormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (norma;l_5.png)
    ====================================================================== --}}
    <footer class="rem-sv8-footer">
        <div class="rem-sv8-container">
            <div class="rem-sv8-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-sv8-logo">
                        <span class="rem-sv8-logo-main">REM</span>
                        <span class="rem-sv8-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-sv8-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-sv8-footer-heading">EXPLORE</h3>
                    <ul class="rem-sv8-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv8-footer-heading">SERVICES</h3>
                    <ul class="rem-sv8-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services/cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv8-footer-heading">CONTACT</h3>
                    <ul class="rem-sv8-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-sv8-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Service VIII JavaScript --}}
    <script src="{{ asset('js/sv8.js') }}"></script>
</body>
</html>