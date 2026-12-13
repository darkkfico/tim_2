<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service VII — Rent a Car (coming soon) | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service VII CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv7.css') }}">
</head>
<body class="rem-sv7-body">

    @php
        $includesList = $includes ?? [
            'Curated, well-maintained vehicles',
            'Flexible daily or weekly terms',
            'Coordinated with rental stays',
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
         1. HEADER + HERO SECTION (serrvise7.jpg)
    ====================================================================== --}}
    <section class="rem-sv7-hero">
        <div class="rem-sv7-hero-overlay"></div>

        <header class="rem-sv7-navbar">
            <div class="rem-sv7-container rem-sv7-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv7-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv7-logo-main">REM</span>
                    <span class="rem-sv7-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv7-nav-links" id="remSv7NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv7-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv7-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv7-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv7-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv7-nav-link">Contact</a>
                </nav>

                <div class="rem-sv7-nav-actions">
                    <div class="rem-sv7-lang" id="remSv7Lang">
                        <button type="button" class="rem-sv7-lang-btn" id="remSv7LangBtn" aria-expanded="false">
                            <span id="remSv7CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv7-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv7-lang-menu" id="remSv7LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv7-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv7-mobile-toggle" id="remSv7MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv7-container rem-sv7-hero-content">
            <p class="rem-sv7-eyebrow rem-sv7-eyebrow--light">SERVICE VII</p>
            <h1 class="rem-sv7-hero-title">Rent a Car (coming soon)</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / COASTAL PHOTO / CTA (serrvise7.jpg)
    ====================================================================== --}}
    <section class="rem-sv7-overview">
        <div class="rem-sv7-container rem-sv7-overview-grid">
            {{-- Left Column: Description & Coastal Villa Image --}}
            <div class="rem-sv7-overview-left">
                <p class="rem-sv7-eyebrow">THE SERVICE</p>
                <p class="rem-sv7-service-lead">
                    A curated fleet available to REM clients and guests. Useful for relocations, diaspora visits, and short-term rental guests who need mobility on arrival.
                </p>

                <div class="rem-sv7-coast-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=85"
                        alt="Coastal residence overlooking the sea with pool terrace"
                        class="rem-sv7-coast-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv7-overview-right">
                <p class="rem-sv7-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv7-includes-list">
                    @foreach ($includesList as $item)
                        <li class="rem-sv7-includes-item">
                            <span class="rem-sv7-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv7-book-wrap">
                    <button
                        type="button"
                        class="rem-sv7-btn-charcoal"
                        id="remSv7BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (7.png)
    ====================================================================== --}}
    <section class="rem-sv7-benefits">
        <div class="rem-sv7-container rem-sv7-three-grid">
            @foreach ($benefitsList as $benefit)
                <article class="rem-sv7-benefit-item" data-reveal>
                    <p class="rem-sv7-eyebrow rem-sv7-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv7-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv7-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv7-steps">
        <div class="rem-sv7-container rem-sv7-three-grid">
            @foreach ($stepsList as $step)
                <article class="rem-sv7-step-item" data-reveal>
                    <h2 class="rem-sv7-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv7-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m"
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv7-request">
        <div class="rem-sv7-watermark" aria-hidden="true">m</div>

        <div class="rem-sv7-container rem-sv7-request-grid">
            {{-- Left Heading --}}
            <div class="rem-sv7-request-left">
                <p class="rem-sv7-eyebrow rem-sv7-eyebrow--muted">REQUEST A SERVICE</p>
                <h2 class="rem-sv7-request-title">Request Rent a Car (coming soon).</h2>
            </div>

            {{-- Right Form --}}
            <div class="rem-sv7-request-right">
                @if (session('service_request_success'))
                    <div class="rem-sv7-alert rem-sv7-alert--success">
                        {{ session('service_request_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-sv7-alert rem-sv7-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('services.request.store') ?? url('/services/rent-a-car/request') }}"
                    method="POST"
                    id="remSv7RequestForm"
                    class="rem-sv7-form"
                >
                    @csrf

                    <div class="rem-sv7-field">
                        <label for="sv7_full_name" class="rem-sv7-sr-only">Full Name</label>
                        <input
                            id="sv7_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-sv7-input"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_email" class="rem-sv7-sr-only">Email</label>
                        <input
                            id="sv7_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email"
                            class="rem-sv7-input"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_phone" class="rem-sv7-sr-only">Phone Number</label>
                        <input
                            id="sv7_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-sv7-input"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_selected_service" class="rem-sv7-sr-only">Selected Service</label>
                        <input
                            id="sv7_selected_service"
                            name="selected_service"
                            type="text"
                            readonly
                            value="{{ old('selected_service', 'Selected Service: Rent a Car (coming soon)  (preselected)') }}"
                            class="rem-sv7-input rem-sv7-input--preselected"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_property_info" class="rem-sv7-sr-only">Property Information</label>
                        <input
                            id="sv7_property_info"
                            name="property_info"
                            type="text"
                            value="{{ old('property_info') }}"
                            placeholder="Property Information (if relevant)"
                            class="rem-sv7-input"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_additional_req" class="rem-sv7-sr-only">Additional Requirements</label>
                        <input
                            id="sv7_additional_req"
                            name="additional_requirements"
                            type="text"
                            value="{{ old('additional_requirements') }}"
                            placeholder="Additional Requirements"
                            class="rem-sv7-input"
                        >
                    </div>

                    <div class="rem-sv7-field">
                        <label for="sv7_message" class="rem-sv7-sr-only">Message</label>
                        <textarea
                            id="sv7_message"
                            name="message"
                            rows="2"
                            placeholder="Message"
                            class="rem-sv7-input rem-sv7-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-sv7-submit-wrap">
                        <button type="submit" class="rem-sv7-btn-submit">
                            SUBMIT REQUEST
                        </button>
                    </div>

                    <p class="rem-sv7-feedback" id="remSv7FormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (norma;l_4.png)
    ====================================================================== --}}
    <footer class="rem-sv7-footer">
        <div class="rem-sv7-container">
            <div class="rem-sv7-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-sv7-logo">
                        <span class="rem-sv7-logo-main">REM</span>
                        <span class="rem-sv7-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-sv7-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-sv7-footer-heading">EXPLORE</h3>
                    <ul class="rem-sv7-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv7-footer-heading">SERVICES</h3>
                    <ul class="rem-sv7-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services/rent-a-car') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv7-footer-heading">CONTACT</h3>
                    <ul class="rem-sv7-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-sv7-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Service VII JavaScript --}}
    <script src="{{ asset('js/sv7.js') }}"></script>
</body>
</html>